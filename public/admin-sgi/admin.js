/* SOPHIS administration: Bootstrap dialogs and Select2, as in SGI logements. */
(() => {
    const $ = window.jQuery;
    const find = (s, root = document) => root.querySelector(s);
    const all = (s, root = document) => [...root.querySelectorAll(s)];
    const modal = find('#admin-modal'), body = find('#admin-modal-body'), footer = find('#admin-modal-footer');
    const csrf = find('meta[name="csrf-token"]').content;
    let opener, controller, formUrl, requestVersion = 0, confirmResolve, confirmValue = false;
    function progress(active) {
        find('#admin-progress').classList.toggle('active', active);
        find('#admin-progress-bar').style.width = active ? '75%' : '100%';
        find('#admin-header-spinner').style.opacity = active ? '1' : '0';
    }
    window.adminToast = (message, type = 'success') => {
        const toast = document.createElement('div');
        toast.className = 'alert admin-toast alert-' + (type === 'error' ? 'danger' : type === 'warning' ? 'warning' : 'success');
        toast.setAttribute('role', 'status');
        const text = document.createElement('span'); text.textContent = message;
        const close = document.createElement('button'); close.className = 'close'; close.type = 'button'; close.setAttribute('aria-label', 'Fermer'); close.textContent = '×'; close.onclick = () => toast.remove();
        toast.append(text, close); find('#admin-toasts').append(toast); setTimeout(() => toast.remove(), 4500);
    };
    function enhance(root) {
        all('select[data-admin-select]', root).forEach(select => {
            if ($(select).hasClass('select2-hidden-accessible')) return;
            $(select).select2({ theme: 'bootstrap4', width: '100%', dropdownParent: select.closest('.modal') ? $(select.closest('.modal')) : $(document.body), minimumResultsForSearch: 6 });
        });
    }
    function destroySelects(root) {
        all('select.select2-hidden-accessible', root).forEach(select => $(select).select2('destroy'));
    }
    function defaultFooter() { footer.innerHTML = '<button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button>'; }
    function installPage(doc) {
        const page = doc.querySelector('#admin-page-content');
        if (!page) throw new Error('Votre session a expiré. Rechargez la page pour vous reconnecter.');
        page.querySelector('.content-heading')?.remove();
        destroySelects(body); body.innerHTML = page.innerHTML;
        defaultFooter();
        const form = find('form[data-admin-form]', body);
        if (form) {
            form.id = 'admin-dialog-form';
            const actions = find('.sgi-form-actions', form);
            if (actions) {
                footer.replaceChildren(...actions.children);
                all('button[type="submit"]', footer).forEach(button => button.setAttribute('form', form.id));
                actions.remove();
            }
        }
        enhance(body);
        const focusTarget = find('.is-invalid, [autofocus], input:not([type="hidden"]), textarea, select', body);
        if ($(modal).hasClass('show')) focusTarget?.focus();
    }
    window.openAdminModal = async (url, title = 'Formulaire', size = 'modal-lg') => {
        opener = document.activeElement; formUrl = new URL(url, location.href).href; controller?.abort(); controller = new AbortController();
        const version = ++requestVersion;
        find('#admin-modal-title').textContent = title;
        const large = ['max-w-5xl', 'max-w-4xl', 'modal-xl'].includes(size);
        find('#admin-modal-dialog').className = 'modal-dialog modal-dialog-centered ' + (large ? 'modal-xl' : 'modal-lg');
        destroySelects(body); body.innerHTML = '<div class="sgi-loading"><span class="admin-spinner"></span><p>Chargement du formulaire…</p></div>';
        defaultFooter(); $(modal).modal('show'); progress(true);
        try {
            const response = await fetch(url, { signal: controller.signal, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } });
            if (!response.ok) throw new Error('Impossible de charger le formulaire.');
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (version !== requestVersion) return;
            installPage(doc);
        } catch (error) {
            if (error.name === 'AbortError') return;
            body.replaceChildren(); const note = document.createElement('div'); note.className = 'alert alert-danger'; note.textContent = error.message; body.append(note);
        } finally { if (version === requestVersion) progress(false); }
    };
    window.closeAdminModal = () => $(modal).modal('hide');
    $(modal).on('shown.bs.modal', () => { enhance(body); find('[autofocus], input:not([type="hidden"]), textarea, button', body)?.focus(); });
    $(modal).on('hidden.bs.modal', () => { controller?.abort(); ++requestVersion; destroySelects(body); body.replaceChildren(); progress(false); opener?.focus(); });
    window.adminConfirm = () => new Promise(resolve => { confirmValue = false; confirmResolve = resolve; $('#admin-confirm').modal('show'); });
    $('#admin-confirm').on('shown.bs.modal', () => { $('.modal-backdrop').last().addClass('sgi-confirm-backdrop'); find('#admin-confirm-cancel').focus(); });
    $('#admin-confirm').on('hidden.bs.modal', () => {
        if ($(modal).hasClass('show')) { document.body.classList.add('modal-open'); $(modal).modal('handleUpdate'); $(modal).data('bs.modal')?._enforceFocus(); }
        const resolve = confirmResolve; confirmResolve = null; resolve?.(confirmValue);
    });
    find('#admin-confirm-ok').onclick = () => { confirmValue = true; $('#admin-confirm').modal('hide'); };
    document.addEventListener('click', event => {
        const link = event.target.closest('[data-admin-modal]');
        if (link) { event.preventDefault(); openAdminModal(link.href, link.dataset.modalTitle || link.textContent.trim(), link.dataset.modalSize); return; }
        if (event.target.closest('[data-modal-close]') && $(modal).hasClass('show')) { event.preventDefault(); closeAdminModal(); }
    });
    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const inModal = body.contains(form), needsConfirm = form.hasAttribute('data-confirm');
        if (!inModal && !needsConfirm) return;
        event.preventDefault();
        if (form.dataset.busy) return;
        form.dataset.busy = '1';
        if (needsConfirm && !(await adminConfirm())) { delete form.dataset.busy; return; }
        if (!inModal) { HTMLFormElement.prototype.submit.call(form); return; }
        const buttons = [...all('button[type="submit"], button:not([type])', form), ...all('button[form="admin-dialog-form"]', footer)];
        buttons.forEach(button => button.disabled = true); progress(true);
        try {
            const response = await fetch(form.action, { method: 'POST', referrer: formUrl, headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, body: new FormData(form) });
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (doc.querySelector('.admin-errors')) { installPage(doc); adminToast('Veuillez corriger les champs indiqués.', 'error'); return; }
            if (!response.ok) throw new Error(response.status === 419 ? 'La session a expiré. Rechargez la page.' : 'Enregistrement impossible. Veuillez réessayer.');
            if (!doc.querySelector('#admin-page-content')) throw new Error('Votre session a expiré. Rechargez la page.');
            if (!form.hasAttribute('data-admin-form') && doc.querySelector('#admin-page-content form')) { installPage(doc); adminToast('Mise à jour effectuée.'); }
            else { closeAdminModal(); location.reload(); }
        } catch (error) { adminToast(error.message, 'error'); }
        finally { delete form.dataset.busy; buttons.forEach(button => button.disabled = false); progress(false); }
    });
    document.addEventListener('change', event => {
        const input = event.target.closest('input[type="file"][data-preview]');
        if (!input?.files[0]) return;
        const preview = find(input.dataset.preview, input.closest('.modal-body') || document);
        if (preview) { if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl); preview.dataset.objectUrl = URL.createObjectURL(input.files[0]); preview.src = preview.dataset.objectUrl; preview.classList.remove('hidden'); }
    });
    const sidebar = find('#admin-sidebar'), overlay = find('#admin-sidebar-overlay');
    const closeSidebar = () => { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); };
    find('#admin-sidebar-toggle').onclick = () => { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); };
    overlay.onclick = closeSidebar;
    const collapse = find('#admin-collapse-toggle');
    function syncCollapse() { const label = document.body.classList.contains('admin-sidebar-collapsed') ? 'Agrandir le menu' : 'Réduire le menu'; collapse.setAttribute('aria-label', label); collapse.title = label; }
    try { if (localStorage.getItem('sophis.admin.sidebar') === '1' && innerWidth >= 1024) document.body.classList.add('admin-sidebar-collapsed'); } catch (_) {}
    collapse.onclick = () => { document.body.classList.toggle('admin-sidebar-collapsed'); try { localStorage.setItem('sophis.admin.sidebar', document.body.classList.contains('admin-sidebar-collapsed') ? '1' : '0'); } catch (_) {} syncCollapse(); };
    syncCollapse();
    find('#admin-menu-search').oninput = event => {
        const term = event.target.value.toLocaleLowerCase().trim(); let count = 0;
        all('.admin-nav-link').forEach(link => { const show = !term || link.dataset.menuLabel.includes(term); link.classList.toggle('hidden', !show); if (show) count++; });
        all('.admin-menu-group').forEach(group => group.classList.toggle('hidden', !find('.admin-nav-link:not(.hidden)', group)));
        find('#admin-menu-empty').classList.toggle('hidden', count > 0);
    };
    find('#admin-user-toggle').onclick = event => { event.stopPropagation(); find('#admin-user-menu').classList.toggle('hidden'); };
    document.addEventListener('click', event => { if (!event.target.closest('#admin-user-menu') && !event.target.closest('#admin-user-toggle')) find('#admin-user-menu').classList.add('hidden'); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !document.body.classList.contains('modal-open')) closeSidebar(); });
    window.addEventListener('pageshow', () => progress(false));
    enhance(document);
    if (find('#admin-toasts').dataset.success) adminToast(find('#admin-toasts').dataset.success);
})();
