/* SOPHIS administration: Bootstrap dialogs and Select2, as in SGI logements. */
(() => {
    const $ = window.jQuery;
    const find = (s, root = document) => root.querySelector(s);
    const all = (s, root = document) => [...root.querySelectorAll(s)];
    const modal = find('#admin-modal'), body = find('#admin-modal-body'), footer = find('#admin-modal-footer');
    const csrf = find('meta[name="csrf-token"]').content;
    let opener, controller, formUrl, requestVersion = 0;
    let hoverTimer;
    let restoringFocus = false;
    function prefetchLink(target) {
        const link = target.closest('[data-admin-modal]');
        if (!link || link.origin !== location.origin) return null;
        // Read-only detail endpoints can have side effects (e.g. mark a message as read).
        return window.adminModalRequests.canPrepare(link.href) ? link : null;
    }
    document.addEventListener('pointerover', event => {
        const link = prefetchLink(event.target);
        if (!link || (event.relatedTarget instanceof Node && link.contains(event.relatedTarget))) return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(() => window.adminModalRequests.warm(link.href), 100);
    });
    document.addEventListener('pointerout', event => {
        const link = prefetchLink(event.target);
        if (link && !(event.relatedTarget instanceof Node && link.contains(event.relatedTarget))) clearTimeout(hoverTimer);
    });
    document.addEventListener('focusin', event => {
        const link = prefetchLink(event.target);
        if (link && !restoringFocus) window.adminModalRequests.warm(link.href);
    });
    function progress(active) {
        find('#admin-progress').classList.toggle('active', active);
        find('#admin-progress-bar').style.width = active ? '75%' : '100%';
        find('#admin-header-spinner').style.opacity = active ? '1' : '0';
    }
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
        const metadata = form || find('[data-admin-detail]', body);
        if (metadata?.dataset.modalTitle) find('#admin-modal-title').textContent = metadata.dataset.modalTitle;
        find('#admin-modal-description').textContent = metadata?.dataset.modalDescription || 'Consultez les informations de cet élément.';
        find('#admin-modal-icon').className = 'fas ' + (metadata?.dataset.modalIcon || 'fa-info-circle');
        if (form) {
            form.id = 'admin-dialog-form';
            if (form.dataset.modalTitle) find('#admin-modal-title').textContent = form.dataset.modalTitle;
            if (form.dataset.modalDescription) find('#admin-modal-description').textContent = form.dataset.modalDescription;
            if (form.dataset.modalIcon) find('#admin-modal-icon').className = 'fas ' + form.dataset.modalIcon;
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
    window.openAdminModal = async (url, title = 'Formulaire', size = 'modal-lg', trigger = document.activeElement) => {
        opener = document.activeElement; formUrl = new URL(url, location.href).href;
        clearTimeout(hoverTimer);
        const prepared = window.adminModalRequests.take(formUrl);
        controller?.abort(); controller = prepared?.controller || new AbortController();
        const requestController = controller;
        const releaseButton = window.adminUi.startButton(trigger);
        let timedOut = false;
        const timeout = setTimeout(() => { timedOut = true; requestController.abort(); }, 45000);
        const version = ++requestVersion;
        find('#admin-modal-title').textContent = title;
        find('#admin-modal-description').textContent = 'Chargement des informations…';
        find('#admin-modal-icon').className = 'fas fa-pen';
        const large = ['max-w-5xl', 'max-w-4xl', 'modal-xl'].includes(size);
        find('#admin-modal-dialog').className = 'modal-dialog modal-dialog-centered ' + (large ? 'modal-xl' : size === 'modal-md' ? 'modal-md' : 'modal-lg');
        destroySelects(body); body.innerHTML = '<div class="sgi-loading"><span class="admin-spinner"></span><p>Chargement du formulaire…</p></div>';
        defaultFooter(); $(modal).modal('show'); progress(true);
        try {
            const html = prepared ? await prepared.promise : await window.adminModalRequests.load(formUrl, requestController.signal);
            const doc = new DOMParser().parseFromString(html, 'text/html');
            if (version !== requestVersion) return;
            installPage(doc);
        } catch (error) {
            if (version !== requestVersion) return;
            if (error.name === 'AbortError' && !timedOut) return;
            if (timedOut) error = new Error('Le serveur met trop de temps à répondre. Réessayez le chargement du formulaire.');
            body.replaceChildren();
            adminAlert(error.message);
        } finally { clearTimeout(timeout); releaseButton(); if (version === requestVersion) progress(false); }
    };
    window.closeAdminModal = () => $(modal).modal('hide');
    // Reuse the shell and reinitialise widgets after an AJAX submission.
    window.adminPage = {
        progress,
        inModal: form => body.contains(form),
        modalUrl: () => formUrl,
        installModal: installPage,
        closeModal: window.closeAdminModal,
        install(doc, url) {
            const next = doc.querySelector('#admin-page-content');
            if (!next) throw new Error('Votre session a expiré. Rechargez la page pour vous reconnecter.');
            const current = find('#admin-page-content');
            document.dispatchEvent(new CustomEvent('admin:before-page-replace', { detail: { root: current } }));
            destroySelects(current);
            current.innerHTML = next.innerHTML;
            if (doc.title) document.title = doc.title;
            const title = doc.querySelector('.admin-header h1');
            if (title) find('.admin-header h1').textContent = title.textContent;
            const user = doc.querySelector('#admin-user-toggle');
            if (user) { find('#admin-user-toggle').innerHTML = user.innerHTML; find('#admin-user-toggle').setAttribute('aria-label', user.getAttribute('aria-label')); }
            for (const selector of ['.stb-profile-heading', '.stb-brand']) {
                const updated = doc.querySelector(selector), current = find(selector);
                if (updated && current) { current.innerHTML = updated.innerHTML; if (updated.hasAttribute('aria-label')) current.setAttribute('aria-label', updated.getAttribute('aria-label')); }
            }
            enhance(current);
            document.dispatchEvent(new CustomEvent('admin:page-updated', { detail: { root: current } }));
            if (url && new URL(url, location.href).href !== location.href) history.pushState({ adminAjax: true }, '', url);
        },
    };
    window.addEventListener('popstate', () => location.reload());

    $(modal).on('shown.bs.modal', () => { enhance(body); find('[autofocus], input:not([type="hidden"]), textarea, button', body)?.focus(); });
    $(modal).on('hidden.bs.modal', () => {
        controller?.abort(); ++requestVersion; destroySelects(body); body.replaceChildren(); progress(false);
        restoringFocus = true; opener?.focus(); restoringFocus = false;
    });
    document.addEventListener('click', event => {
        const link = event.target.closest('[data-admin-modal]');
        if (link) { event.preventDefault(); openAdminModal(link.href, link.dataset.modalTitle || link.textContent.trim(), link.dataset.modalSize, link); return; }
        if (event.target.closest('[data-modal-close]') && $(modal).hasClass('show')) { event.preventDefault(); closeAdminModal(); }
    });
    document.addEventListener('change', event => {
        const input = event.target.closest('input[type="file"][data-preview]');
        if (!input?.files[0]) return;
        const preview = find(input.dataset.preview, input.closest('.modal-body') || document);
        if (preview) { if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl); preview.dataset.objectUrl = URL.createObjectURL(input.files[0]); preview.src = preview.dataset.objectUrl; preview.hidden = false; preview.classList.remove('hidden'); }
    });
    const sidebar = find('#admin-sidebar'), overlay = find('#admin-sidebar-overlay');
    const closeSidebar = () => { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); if (innerWidth < 1024) find('#admin-sidebar-toggle').setAttribute('aria-expanded', 'false'); };
    find('#admin-sidebar-toggle').onclick = () => {
        if (innerWidth >= 1024) collapse.click();
        else {
            const opening = sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !opening);
            overlay.classList.toggle('hidden', !opening);
            find('#admin-sidebar-toggle').setAttribute('aria-expanded', String(opening));
        }
    };
    overlay.onclick = closeSidebar;
    const collapse = find('#admin-collapse-toggle');
    function syncCollapse() {
        const collapsed = document.body.classList.contains('admin-sidebar-collapsed');
        const label = collapsed ? 'Agrandir le menu' : 'Réduire le menu';
        collapse.setAttribute('aria-label', label); collapse.title = label;
        const toggle = find('#admin-sidebar-toggle');
        toggle.setAttribute('aria-label', innerWidth >= 1024 ? label : 'Ouvrir ou fermer le menu');
        toggle.title = innerWidth >= 1024 ? label : 'Menu';
        toggle.setAttribute('aria-expanded', String(innerWidth >= 1024 ? !collapsed : !sidebar.classList.contains('-translate-x-full')));
    }
    try { if (localStorage.getItem('sophis.admin.sidebar') === '1' && innerWidth >= 1024) document.body.classList.add('admin-sidebar-collapsed'); } catch (_) {}
    collapse.onclick = () => { document.body.classList.toggle('admin-sidebar-collapsed'); try { localStorage.setItem('sophis.admin.sidebar', document.body.classList.contains('admin-sidebar-collapsed') ? '1' : '0'); } catch (_) {} syncCollapse(); };
    syncCollapse();
    window.addEventListener('resize', syncCollapse);
    find('#admin-menu-search').oninput = event => {
        const term = event.target.value.toLocaleLowerCase().trim(); let count = 0;
        all('.admin-nav-link').forEach(link => { const show = !term || link.dataset.menuLabel.includes(term); link.classList.toggle('hidden', !show); if (show) count++; });
        all('.admin-menu-group').forEach(group => group.classList.toggle('hidden', !find('.admin-nav-link:not(.hidden)', group)));
        find('#admin-menu-empty').classList.toggle('hidden', count > 0);
    };
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !document.body.classList.contains('modal-open')) closeSidebar(); });
    window.addEventListener('pageshow', () => progress(false));
    enhance(document);
})();
