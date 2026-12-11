import { success, failure } from '../feedback';
import { CheckCircle2, ExternalLink, LoaderCircle } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import api from '../api';

const initial={nom:'',prenoms:'',telephone:'',email:'',modeles_id:'',categorie:'',taille:'',quantite:1,couleur:'',message:'',urgence:false};
export default function OrderForm({preselected=''}){
 const pending=useRef(false);
 const [form,setForm]=useState({...initial,modeles_id:preselected}); const [modeles,setModeles]=useState([]); const [loading,setLoading]=useState(false); const [result,setResult]=useState(null); const [errors,setErrors]=useState({});
 useEffect(()=>{api.get('/modeles').then(r=>setModeles(r.data)).catch(()=>{});},[]);
 useEffect(()=>{if(preselected)setForm(f=>({...f,modeles_id:String(preselected)}));},[preselected]);
 const change=e=>{const {name,value,type,checked}=e.target;setForm(f=>({...f,[name]:type==='checkbox'?checked:value}));setErrors(er=>({...er,[name]:null}));};
 const submit=async e=>{e.preventDefault();if(pending.current)return;pending.current=true;setLoading(true);setResult(null);setErrors({});try{const payload={...form,modeles_id:form.modeles_id||null,quantite:Number(form.quantite)};const {data}=await api.post('/commandes',payload);setResult(data);success(data.message || 'Votre demande a été enregistrée.');}catch(err){setErrors(err.response?.data?.errors||{});await failure(err);}finally{pending.current=false;setLoading(false)}};
 if(result)return <div className="success-panel"><CheckCircle2/><p className="eyebrow">Commande enregistrée</p><h3>Merci, votre demande est entre de bonnes mains.</h3><p>Notre atelier vous répondra pour confirmer les mesures, le délai et le devis final.</p><a className="btn btn-dark" href={result.whatsapp_url} target="_blank" rel="noreferrer">Finaliser sur WhatsApp <ExternalLink size={17}/></a></div>;
 return <form className="order-form" onSubmit={submit}><div className="form-grid">
  <Field label="Nom *" name="nom" value={form.nom} onChange={change} error={errors.nom}/><Field label="Prénoms *" name="prenoms" value={form.prenoms} onChange={change} error={errors.prenoms}/>
  <Field label="WhatsApp *" name="telephone" type="tel" placeholder="+225 07 00 00 00 00" value={form.telephone} onChange={change} error={errors.telephone}/><Field label="E-mail" name="email" type="email" value={form.email} onChange={change} error={errors.email}/>
  <label className="field"><span>Modèle choisi</span><select name="modeles_id" value={form.modeles_id} onChange={change}><option value="">Création sur mesure</option>{modeles.map(m=><option value={m.id} key={m.id}>{m.nom}</option>)}</select></label>
  <label className="field"><span>Catégorie</span><select name="categorie" value={form.categorie} onChange={change}><option value="">À préciser</option>{['Homme','Femme','Couple','Mariage','Cérémonie','Tenue traditionnelle','Collection spéciale'].map(v=><option key={v}>{v}</option>)}</select></label>
  <Field label="Taille *" name="taille" placeholder="S, M, L ou mesures" value={form.taille} onChange={change} error={errors.taille}/><Field label="Quantité *" name="quantite" type="number" min="1" max="20" value={form.quantite} onChange={change} error={errors.quantite}/>
  <Field label="Couleur souhaitée *" name="couleur" value={form.couleur} onChange={change} error={errors.couleur}/>
  <label className="field field-check"><input type="checkbox" name="urgence" checked={form.urgence} onChange={change}/><span>Ma commande est urgente</span></label>
  <label className="field field-full"><span>Votre message</span><textarea name="message" rows="5" value={form.message} onChange={change} placeholder="Occasion, date souhaitée, inspirations, précisions…"/></label>
 </div><button className="btn btn-dark submit-btn" disabled={loading}>{loading?<><LoaderCircle className="spin"/> Enregistrement…</>:'Envoyer ma demande'}</button><p className="form-note">En envoyant ce formulaire, vous acceptez d’être recontacté·e par l’atelier.</p></form>
}
function Field({label,error,...props}){return <label className="field"><span>{label}</span><input {...props}/>{error&&<small>{error[0]}</small>}</label>}
