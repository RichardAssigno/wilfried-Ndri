/* Settings uploads: explicit progress, JSON responses and bounded network waits. */
(() => {
    const form = document.querySelector('form[data-settings-form]');
    if (!form) return;

    const status = form.querySelector('[data-settings-status]');
    const files = [...form.querySelectorAll('input[type="file"]')];
    let busy = false;

    function show(message, type = 'info') {
        status.textContent = type === 'info' ? message : '';
        status.className = 'sgi-upload-progress';
        status.hidden = type !== 'info';
        status.setAttribute('role', 'status');
        if (type === 'danger') window.adminAlert?.(message);
        else if (type === 'success') window.adminToast?.(message);
    }

    function preview(input, url) {
        const image = form.querySelector(`[data-settings-preview="${input.name}"]`);
        if (!image) return;
        if (image.dataset.objectUrl) URL.revokeObjectURL(image.dataset.objectUrl);
        delete image.dataset.objectUrl;
        if (url) {
            image.src = url;
            image.hidden = false;
            image.classList.remove('hidden');
        }
    }

    files.forEach(input => input.addEventListener('change', () => {
        input.setCustomValidity('');
        const file = input.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            input.setCustomValidity('Cette image dépasse la limite de 2 Mo.');
            show('Cette image dépasse la limite de 2 Mo. Choisissez une image plus légère.', 'danger');
            return;
        }
        if (file.type && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            input.setCustomValidity('Choisissez une image JPG, PNG ou WEBP.');
            show('Choisissez une image JPG, PNG ou WEBP.', 'danger');
            input.reportValidity();
            return;
        }
        const image = form.querySelector(`[data-settings-preview="${input.name}"]`);
        if (image) {
            preview(input, URL.createObjectURL(file));
            image.dataset.objectUrl = image.src;
        }
        status.hidden = true;
    }));

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (busy || !form.reportValidity()) return;

        const data = new FormData(form);
        const controls = [...form.elements].filter(control => 'disabled' in control);
        const disabled = controls.map(control => control.disabled);
        const releaseButtons = window.adminUi?.startForm(form, event.submitter) || (() => {});
        const request = new XMLHttpRequest();
        busy = true;
        controls.forEach(control => { control.disabled = true; });
        form.setAttribute('aria-busy', 'true');
        show('Envoi des paramètres…');

        function restore() {
            busy = false;
            controls.forEach((control, index) => { control.disabled = disabled[index]; });
            releaseButtons();
            form.removeAttribute('aria-busy');
        }

        request.upload.addEventListener('progress', event => {
            if (!event.lengthComputable) return;
            const percent = Math.round(event.loaded / event.total * 100);
            show(percent < 100 ? `Envoi des paramètres : ${percent} %` : 'Envoi terminé. Enregistrement sur le serveur…');
        });
        request.addEventListener('load', () => {
            let response;
            try { response = JSON.parse(request.responseText); } catch (_) { /* Handled below. */ }

            if (request.status >= 200 && request.status < 300 && response?.message && !response.errors) {
                for (const input of files) {
                    if (response.images?.[input.name]) preview(input, response.images[input.name]);
                    input.value = '';
                }
                if (response.images?.logo) {
                    const logo = document.querySelector('.admin-logo');
                    if (logo) {
                        const image = document.createElement('img');
                        image.className = logo.className;
                        image.src = response.images.logo;
                        image.alt = String(data.get('values[site_name]') || 'Logo du site');
                        logo.replaceWith(image);
                    }
                    const favicon = document.querySelector('link[rel="icon"]');
                    if (favicon) favicon.href = response.images.logo;
                }
                show(response.message, 'success');
                return;
            }

            if (request.status === 422 && response?.errors) {
                show(Object.values(response.errors).flat().join(' '), 'danger');
            } else if (request.status === 413) {
                show('Le serveur refuse la taille de cet envoi. Choisissez une image plus légère.', 'danger');
            } else if ([401, 419].includes(request.status) || (request.status === 200 && !response)) {
                show('Votre session a expiré. Rechargez la page pour vous reconnecter.', 'danger');
            } else {
                show(`Enregistrement impossible (erreur ${request.status}). Vérifiez les journaux du serveur.`, 'danger');
            }
        });
        request.addEventListener('error', () => show('Connexion interrompue. Vérifiez votre connexion, puis actualisez les paramètres avant de réessayer.', 'danger'));
        request.addEventListener('timeout', () => show('Le serveur ne répond pas après deux minutes. Actualisez les paramètres pour vérifier si l’enregistrement a abouti avant de réessayer.', 'danger'));
        request.addEventListener('abort', () => show('Envoi interrompu. Actualisez les paramètres avant de réessayer.', 'danger'));
        request.addEventListener('loadend', restore);

        try {
            request.open('POST', form.action);
            request.timeout = 120000;
            request.setRequestHeader('Accept', 'application/json');
            request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            request.send(data);
        } catch (_) {
            restore();
            show('Impossible de démarrer l’envoi. Rechargez la page et réessayez.', 'danger');
        }
    });
})();
