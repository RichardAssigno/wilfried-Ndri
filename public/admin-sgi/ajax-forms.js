/* Every admin form uses AJAX, including login, filters and actions outside dialogs. */
(() => {
    const fieldKey = name => name.replace(/\[([^\]]*)\]/g, (_, key) => key ? `.${key}` : '');

    function clearErrors(form) {
        form.querySelectorAll('[data-ajax-error], .invalid-feedback').forEach(node => node.remove());
        for (const field of form.elements) {
            field.classList?.remove('is-invalid');
            field.removeAttribute('aria-invalid');
            const described = field.getAttribute('aria-describedby');
            if (described) {
                const ids = described.split(/\s+/).filter(id => document.getElementById(id));
                if (ids.length) field.setAttribute('aria-describedby', ids.join(' '));
                else field.removeAttribute('aria-describedby');
            }
        }
    }

    function markErrors(form, errors = {}) {
        let first;
        for (const [key, messages] of Object.entries(errors)) {
            const field = [...form.elements].find(input => fieldKey(input.name || '') === key || key.startsWith(`${fieldKey(input.name || '')}.`));
            if (!field) continue;
            first ||= field;
            field.classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
            const note = document.createElement('div');
            note.className = 'invalid-feedback d-block';
            note.dataset.ajaxError = '1';
            note.id = `ajax-error-${Math.random().toString(36).slice(2)}`;
            note.textContent = [].concat(messages).join(' ');
            field.setAttribute('aria-describedby', `${field.getAttribute('aria-describedby') || ''} ${note.id}`.trim());
            field.after(note);
        }
        return first;
    }

    async function loadPage(url, signal) {
        const response = await fetch(url, {
            credentials: 'same-origin', cache: 'no-store', signal,
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        });
        if (!response.ok) throw new Error('Impossible d’actualiser les informations. Rechargez la page.');
        const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (!doc.querySelector('#admin-page-content')) throw new Error('Votre session a expiré. Rechargez la page pour vous reconnecter.');
        return doc;
    }

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !document.body.classList.contains('admin-shell') || form.hasAttribute('data-settings-form') || form.hasAttribute('data-header-form')) return;
        event.preventDefault();
        if (form.dataset.busy) return;
        form.dataset.busy = '1';
        let release = () => {};
        let timer;
        const controller = new AbortController();
        const page = window.adminPage;
        const inModal = page?.inModal(form);
        try {
            if (form.hasAttribute('data-confirm') && !await adminConfirm(form.dataset.confirm || undefined, {
                title: form.dataset.confirmTitle, icon: form.dataset.confirmIcon,
                confirmButtonText: form.dataset.confirmButton, confirmButtonColor: form.dataset.confirmColor,
            })) return;

            clearErrors(form);
            const submitter = event.submitter;
            const method = (submitter?.getAttribute('formmethod') || form.method || 'GET').toUpperCase();
            const url = new URL(submitter?.getAttribute('formaction') || form.action || location.href, location.href);
            if (url.origin !== location.origin) throw new Error('La destination de ce formulaire est invalide.');
            const data = new FormData(form);
            if (submitter?.name) data.append(submitter.name, submitter.value);
            release = window.adminUi.startForm(form, submitter);
            form.setAttribute('aria-busy', 'true');
            page?.progress(true);
            timer = setTimeout(() => controller.abort(), 120000);

            if (method === 'GET') {
                url.search = '';
                for (const [name, value] of data) url.searchParams.append(name, typeof value === 'string' ? value : value.name);
                page.install(await loadPage(url.href, controller.signal), url.href);
                return;
            }

            window.adminModalRequests?.clear();
            const deletingContact = data.get('_method') === 'DELETE' && /^\/admin\/contacts\/\d+$/.test(url.pathname);
            const response = await fetch(url.href, {
                method, body: data, signal: controller.signal, credentials: 'same-origin',
                referrer: inModal && !deletingContact ? page.modalUrl() : location.href,
                headers: {
                    Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || data.get('_token') || '',
                },
            });
            const result = await response.json().catch(() => null);
            if (!response.ok || !result || response.redirected) {
                const first = markErrors(form, result?.errors);
                const messages = Object.values(result?.errors || {}).flat();
                const defaults = {
                    401: 'Votre session a expiré. Rechargez la page pour vous reconnecter.',
                    403: 'Vous ne disposez pas des droits nécessaires.',
                    413: 'Cet envoi dépasse la taille autorisée. Choisissez des fichiers plus légers.',
                    419: 'Votre session a expiré. Rechargez la page pour vous reconnecter.',
                    429: 'Trop de tentatives. Patientez avant de réessayer.',
                };
                await adminAlert(defaults[response.status] || messages.join('\n') || (response.status < 500 && result?.message) || 'Enregistrement impossible. Veuillez réessayer.', 'error', response.status === 422 ? 'Formulaire à vérifier' : undefined);
                first?.focus();
                return;
            }

            const destination = new URL(result.redirect || location.href, location.href);
            if (destination.origin !== location.origin) throw new Error('La destination de la réponse est invalide.');
            if (/^\/admin\/(login|logout)$/.test(url.pathname)) {
                window.adminUi.rememberMessage(result.message);
                location.assign(destination.href);
                return;
            }

            adminToast(result.message || 'Enregistrement effectué.');
            try {
                if (inModal) {
                    if (form.hasAttribute('data-admin-form') || deletingContact) page.closeModal();
                    else page.installModal(await loadPage(page.modalUrl(), controller.signal));
                    page.install(await loadPage(location.href, controller.signal));
                } else {
                    page.install(await loadPage(destination.href, controller.signal), destination.href);
                }
            } catch (error) {
                await adminAlert(`L’enregistrement a réussi. ${error.name === 'AbortError' ? 'Actualisez la page pour voir les modifications.' : error.message}`, 'warning', 'Actualisation nécessaire');
            }
        } catch (error) {
            await adminAlert(error.name === 'AbortError'
                ? 'Le serveur ne répond pas après deux minutes. Actualisez la page pour vérifier le résultat avant de réessayer.'
                : error instanceof TypeError ? 'Connexion interrompue. Vérifiez votre connexion et le résultat avant de réessayer.' : error.message);
        } finally {
            clearTimeout(timer);
            delete form.dataset.busy;
            form.removeAttribute('aria-busy');
            release();
            page?.progress(false);
        }
    });
})();
