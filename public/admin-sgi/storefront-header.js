(() => {
    const objectUrls = new Set();
    const formSelector = 'form[data-header-form]';
    function initialize() {
        const form = document.querySelector(formSelector);
        if (!form) return;
        const videoFields = form.querySelector('[data-header-video-fields]');
        const kind = form.querySelector('[data-header-kind]');
        if (videoFields && kind) videoFields.hidden = kind.value !== 'video';
    }
    document.addEventListener('change', event => {
        const input = event.target;
        const form = input.closest(formSelector);
        if (!form) return;
        if (input.matches('[data-header-kind]')) { initialize(); return; }
        if (!input.matches('[data-header-file]')) return;
        input.setCustomValidity('');
        const file = input.files[0];
        const libraryFile = input.name === 'file';
        const video = input.name === 'hero_video' || (libraryFile && file?.type.startsWith('video/'));
        const media = form.querySelector(`[data-header-preview="${libraryFile ? (video ? 'file-video' : 'file-image') : input.name}"]`);
        if (!media) return;
        if (media.dataset.objectUrl) {
            URL.revokeObjectURL(media.dataset.objectUrl);
            objectUrls.delete(media.dataset.objectUrl);
            delete media.dataset.objectUrl;
        }
        if (!file) {
            if (media.dataset.originalSrc) media.src = media.dataset.originalSrc;
            return;
        }
        const limit = libraryFile && !video ? 5 : Number(input.dataset.maxMb);
        const types = video ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp'];
        if (file.size > limit * 1024 * 1024 || (file.type && !types.includes(file.type))) {
            const message = file.size > limit * 1024 * 1024 ? `Ce fichier dépasse la limite de ${limit} Mo.` : video ? 'Choisissez une vidéo MP4 ou WEBM.' : 'Choisissez une image JPG, PNG ou WEBP.';
            input.setCustomValidity(message);
            window.adminAlert(message, 'warning');
            return;
        }
        media.dataset.originalSrc ||= media.getAttribute('src') || '';
        const url = URL.createObjectURL(file);
        objectUrls.add(url);
        media.dataset.objectUrl = url;
        media.src = url;
        media.hidden = false;
        if (libraryFile) form.querySelector(`[data-header-preview="${video ? 'file-image' : 'file-video'}"]`).hidden = true;
    });
    document.addEventListener('submit', event => {
        const form = event.target;
        if (!form.matches(formSelector)) return;
        event.preventDefault();
        if (form.dataset.busy || !form.reportValidity()) return;
        const data = new FormData(form);
        const status = form.querySelector('[data-header-status]');
        const controls = [...form.elements].filter(element => 'disabled' in element);
        const disabled = controls.map(element => element.disabled);
        const release = window.adminUi.startForm(form, event.submitter);
        const xhr = new XMLHttpRequest();
        form.dataset.busy = '1';
        form.setAttribute('aria-busy', 'true');
        controls.forEach(element => { element.disabled = true; });
        const progress = message => { status.hidden = false; status.textContent = message; };
        const restore = () => {
            controls.forEach((element, index) => { element.disabled = disabled[index]; });
            delete form.dataset.busy;
            form.removeAttribute('aria-busy');
            status.hidden = true;
            release();
        };
        progress(form.hasAttribute('data-header-library-form') ? 'Ajout du média…' : 'Envoi de l’en-tête…');
        xhr.upload.addEventListener('progress', event => {
            if (!event.lengthComputable) return;
            const percent = Math.round(event.loaded / event.total * 100);
            progress(percent < 100 ? `Envoi des médias : ${percent} %` : 'Enregistrement sur le serveur…');
        });
        xhr.addEventListener('load', async () => {
            let result;
            try { result = JSON.parse(xhr.responseText); } catch { /* Report the session or server response below. */ }
            if (xhr.status >= 200 && xhr.status < 300 && result?.message && !result.errors && !xhr.responseURL.includes('/login')) {
                window.adminToast(result.message);
                try {
                    const response = await fetch(form.action, {credentials:'same-origin', cache:'no-store', signal:AbortSignal.timeout(30000)});
                    if (!response.ok) throw new Error();
                    const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                    if (!doc.querySelector(formSelector)) throw new Error();
                    window.adminPage.install(doc, form.action);
                } catch {
                    window.adminAlert('L’en-tête a été enregistré. Actualisez la page pour voir les médias enregistrés.', 'warning');
                }
                return;
            }
            const messages = {401:'Votre session a expiré. Rechargez la page.', 403:'Vous ne disposez pas des droits nécessaires.', 419:'Votre session a expiré. Rechargez la page.', 413:'Cet envoi dépasse la taille autorisée par le serveur. Choisissez un fichier plus léger.'};
            window.adminAlert(messages[xhr.status] || Object.values(result?.errors || {}).flat().join('\n') || 'Enregistrement impossible. Rechargez la page et réessayez.', 'error');
        });
        xhr.addEventListener('error', () => window.adminAlert('Connexion interrompue. Vérifiez votre connexion et le résultat avant de réessayer.'));
        xhr.addEventListener('timeout', () => window.adminAlert('L’envoi a dépassé cinq minutes. Actualisez la page pour vérifier le résultat avant de réessayer.'));
        xhr.addEventListener('abort', () => window.adminAlert('Envoi interrompu. Actualisez la page pour vérifier le résultat.'));
        xhr.addEventListener('loadend', restore);
        try {
            xhr.open('POST', form.action);
            xhr.timeout = 300000;
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.send(data);
        } catch {
            restore();
            window.adminAlert('Impossible de démarrer l’envoi. Rechargez la page et réessayez.');
        }
    });
    function cleanup() { objectUrls.forEach(url => URL.revokeObjectURL(url)); objectUrls.clear(); }
    document.addEventListener('admin:before-page-replace', cleanup);
    window.addEventListener('pagehide', cleanup);
    document.addEventListener('admin:page-updated', initialize);
    initialize();
})();
