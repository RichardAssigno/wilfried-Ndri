const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

function setup(library = false) {
    const handlers = {}, messages = [], status = {hidden:true}, kind = {value:'video'}, videoFields = {hidden:false};
    const button = {disabled:false}, alreadyDisabled = {disabled:true};
    let installed = 0, sent = 0;
    const previews = {image:{hidden:true,dataset:{},getAttribute:()=>''},video:{hidden:true,dataset:{},getAttribute:()=>''}};
    const form = {
        action:'https://sophis.test/admin/en-tete', dataset:{}, elements:[button, alreadyDisabled],
        matches:() => true, reportValidity:() => true, hasAttribute:()=>library, setAttribute(){}, removeAttribute(){},
        querySelector(selector) {
            if(selector==='[data-header-kind]')return library?null:kind;
            if(selector==='[data-header-video-fields]')return library?null:videoFields;
            if(selector.includes('file-image'))return previews.image;
            if(selector.includes('file-video'))return previews.video;
            return status;
        },
    };
    class Request {
        constructor() { this.handlers={}; this.upload={addEventListener:(name,handler) => {this.progress=handler;}}; Request.current=this; }
        addEventListener(name,handler) { this.handlers[name]=handler; }
        open(){} setRequestHeader(){} send(){sent++;}
        async finish(event, code=0, result='') {this.status=code; this.responseText=result; this.responseURL=form.action; const done=this.handlers[event](); this.handlers.loadend(); await done;}
    }
    vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../../public/admin-sgi/storefront-header.js'),'utf8'), {
        document:{querySelector:() => form,addEventListener:(name,handler)=>{handlers[name]=handler;}},
        window:{addEventListener(){},adminAlert:(message,type)=>messages.push({message,type}),adminToast:message=>messages.push({message,type:'success'}),adminUi:{startForm:()=>()=>{}},adminPage:{install:()=>{installed++;}}},
        XMLHttpRequest:Request,FormData:class {},URL:{createObjectURL:()=> 'blob:preview',revokeObjectURL(){}},AbortSignal,
        fetch:async()=>({ok:true,text:async()=>'<form/>'}),DOMParser:class {parseFromString(){return {querySelector:()=>form};}},
    });
    const submit=()=>handlers.submit({target:form,preventDefault(){}});
    return {submit,form,button,alreadyDisabled,status,messages,kind,videoFields,previews,handlers,get request(){return Request.current;},get sent(){return sent;},get installed(){return installed;}};
}

test('header upload blocks duplicate submits, shows progress and restores original disabled states on timeout',async()=>{
    const s=setup(); s.submit(); s.submit(); assert.equal(s.sent,1); assert.equal(s.request.timeout,300000);
    s.request.progress({lengthComputable:true,loaded:25,total:100}); assert.match(s.status.textContent,/25 %/);
    await s.request.finish('timeout'); assert.equal(s.button.disabled,false); assert.equal(s.alreadyDisabled.disabled,true); assert.equal(s.form.dataset.busy,undefined);
    assert.match(s.messages.at(-1).message,/cinq minutes/); s.submit(); assert.equal(s.sent,2);
});
test('header upload validation and server limits use SweetAlert and retain the current form',async()=>{
    for(const [code,result,message] of [[422,JSON.stringify({errors:{hero_video:['Vidéo invalide.']}}),/Vidéo invalide/],[413,'',/taille/],[419,'',/session/]]) {
        const s=setup(); s.submit(); await s.request.finish('load',code,result); assert.match(s.messages.at(-1).message,message); assert.equal(s.installed,0); assert.equal(s.button.disabled,false);
    }
});
test('successful header save notifies once and refreshes the persisted form without navigation',async()=>{
    const s=setup(); s.submit(); await s.request.finish('load',200,JSON.stringify({message:'En-tête enregistré.'}));
    assert.equal(s.messages.length,1); assert.equal(s.messages[0].type,'success'); assert.equal(s.installed,1); assert.equal(s.status.hidden,true); assert.equal(s.button.disabled,false);
});
test('changing media mode reveals only the applicable video controls',()=>{
    const s=setup(); s.kind.value='image'; s.handlers.change({target:{closest:()=>s.form,matches:selector=>selector==='[data-header-kind]'}}); assert.equal(s.videoFields.hidden,true);
    s.kind.value='video'; s.handlers['admin:page-updated'](); assert.equal(s.videoFields.hidden,false);
});
test('library upload initializes without the former mode selector and refreshes its list after saving',async()=>{
    const s=setup(true); s.submit(); assert.match(s.status.textContent,/Ajout du média/);
    await s.request.finish('load',200,JSON.stringify({message:'Média ajouté.'})); assert.equal(s.installed,1); assert.equal(s.messages[0].type,'success');
});
test('library previews distinguish photos and videos and enforce the photo size limit',()=>{
    const s=setup(true); let validity='';
    const input={name:'file',dataset:{maxMb:'100'},files:[{type:'image/jpeg',size:1000}],closest:()=>s.form,matches:selector=>selector==='[data-header-file]',setCustomValidity:message=>{validity=message;}};
    s.handlers.change({target:input}); assert.equal(s.previews.image.hidden,false); assert.equal(s.previews.video.hidden,true);
    input.files=[{type:'video/mp4',size:20*1024*1024}]; s.handlers.change({target:input}); assert.equal(s.previews.video.hidden,false); assert.equal(s.previews.image.hidden,true);
    input.files=[{type:'image/jpeg',size:6*1024*1024}]; s.handlers.change({target:input}); assert.match(validity,/5 Mo/); assert.match(s.messages.at(-1).message,/5 Mo/);
});
