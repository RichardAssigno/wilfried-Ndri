(() => {
    const header = document.querySelector('.stb-header');
    if (!header) return;
    const panels = [...header.querySelectorAll('[data-topbar-panel]')];
    const toggles = [...header.querySelectorAll('[data-topbar-toggle]')];
    const searchDialog = document.querySelector('#topbar-search-dialog');
    const settingsDialog = document.querySelector('#topbar-settings-dialog');
    const query = searchDialog.querySelector('[data-topbar-query]');
    const results = searchDialog.querySelector('[data-topbar-results]');
    let returnFocus;
    function closePanels(focus = false) {
        const active = toggles.find(toggle => toggle.getAttribute('aria-expanded') === 'true');
        panels.forEach(panel => { panel.hidden = true; });
        toggles.forEach(toggle => toggle.setAttribute('aria-expanded', 'false'));
        if (focus) active?.focus();
    }
    toggles.forEach(toggle => toggle.addEventListener('click', () => {
        const panel = document.getElementById(toggle.dataset.topbarToggle);
        const opening = panel.hidden;
        closePanels();
        if (opening) {
            panel.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            if (panel.id === 'topbar-notifications') refreshNotifications();
        }
    }));
    document.addEventListener('click', event => {
        if (!event.target.closest('.stb-dropdown')) closePanels();
    });
    document.addEventListener('focusin', event => {
        if (!event.target.closest('.stb-dropdown')) closePanels();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closePanels(true);
    });
    const normalize = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('fr');
    function renderResults() {
        const terms = normalize(query.value.trim()).split(/\s+/).filter(Boolean);
        const pages = [...document.querySelectorAll('.admin-nav-link')].filter(link => terms.every(term => normalize(link.textContent).includes(term)));
        results.replaceChildren();
        pages.forEach(link => {
            const item = document.createElement('a');
            item.href = link.href;
            const icon = link.querySelector('svg')?.cloneNode(true);
            if (icon) { icon.setAttribute('aria-hidden', 'true'); item.append(icon); }
            const label = document.createElement('span');
            label.textContent = link.textContent.trim();
            item.append(label);
            const arrow = document.createElement('i');
            arrow.className = 'fas fa-arrow-right'; arrow.setAttribute('aria-hidden', 'true');
            item.append(arrow);
            results.append(item);
        });
        searchDialog.querySelector('[data-topbar-search-status]').textContent = pages.length ? `${pages.length} rubrique(s) disponible(s)` : 'Aucune rubrique trouvée. Essayez un autre mot.';
    }
    function openDialog(dialog) {
        returnFocus = document.activeElement;
        closePanels();
        if (!dialog.open) dialog.showModal();
        document.body.classList.add('stb-dialog-open');
        if (dialog === searchDialog) { query.value = ''; renderResults(); query.focus(); }
    }
    header.querySelector('[data-topbar-search]').addEventListener('click', () => openDialog(searchDialog));
    header.querySelector('[data-topbar-drawer]').addEventListener('click', () => openDialog(settingsDialog));
    [searchDialog, settingsDialog].forEach(dialog => {
        dialog.querySelector('[data-close-topbar-dialog]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => {
            const rect = dialog.getBoundingClientRect();
            if (event.target === dialog && (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom)) dialog.close();
        });
        dialog.addEventListener('close', () => {
            document.body.classList.remove('stb-dialog-open');
            returnFocus?.focus();
        });
    });
    query.addEventListener('input', renderResults);
    searchDialog.addEventListener('keydown', event => {
        const links = [...results.querySelectorAll('a')];
        if (['ArrowDown','ArrowUp'].includes(event.key)) {
            event.preventDefault();
            const index = links.indexOf(document.activeElement);
            links[(index + (event.key === 'ArrowDown' ? 1 : links.length - 1) + links.length) % links.length]?.focus();
        } else if (event.key === 'Enter' && document.activeElement === query) {
            event.preventDefault(); links[0]?.click();
        }
    });
    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && !document.querySelector('.modal.show, .swal2-container') && !settingsDialog.open) {
            event.preventDefault(); openDialog(searchDialog);
        }
    });
    const fullscreen = header.querySelector('[data-topbar-fullscreen]');
    if (!document.fullscreenEnabled) fullscreen.hidden = true;
    fullscreen.addEventListener('click', async () => {
        try {
            if (document.fullscreenElement) await document.exitFullscreen();
            else await document.documentElement.requestFullscreen();
        } catch { window.adminAlert('Le navigateur ne permet pas le plein écran dans cette fenêtre.', 'info'); }
    });
    document.addEventListener('fullscreenchange', () => {
        const active = Boolean(document.fullscreenElement);
        fullscreen.setAttribute('aria-pressed', String(active));
        fullscreen.setAttribute('aria-label', active ? 'Quitter le plein écran' : 'Passer en plein écran');
        fullscreen.title = active ? 'Quitter le plein écran' : 'Plein écran';
        fullscreen.querySelector('i').className = active ? 'fas fa-compress' : 'fas fa-expand';
    });
    let notificationRequest;
    async function refreshNotifications() {
        if (notificationRequest) { notificationRequest.abort(); }
        const controller = new AbortController(); notificationRequest = controller;
        const timeout = setTimeout(() => controller.abort(), 15000);
        try {
            const panel = document.getElementById('topbar-notifications');
            const response = await fetch(panel.dataset.refreshUrl, {credentials:'same-origin', cache:'no-store', signal:controller.signal, headers:{Accept:'application/json'}});
            if (!response.ok || response.redirected) return;
            const data = await response.json();
            if (controller.signal.aborted || !Number.isInteger(data.count) || data.count < 0 || typeof data.html !== 'string') return;
            panel.innerHTML = data.html;
            const badge = header.querySelector('[data-topbar-count]');
            badge.hidden = data.count === 0; badge.textContent = data.count > 99 ? '99+' : data.count;
            header.querySelector('.stb-bell').setAttribute('aria-label', `Notifications : ${data.count} en attente`);
        } catch { /* Keep the last successful summary if the network is unavailable. */ }
        finally { clearTimeout(timeout); if (notificationRequest === controller) notificationRequest = null; }
    }
    document.addEventListener('admin:page-updated', refreshNotifications);
    window.addEventListener('focus', refreshNotifications);
    window.addEventListener('pagehide', () => { notificationRequest?.abort(); closePanels(); [searchDialog, settingsDialog].forEach(dialog => { if (dialog.open) dialog.close(); }); });

    // Immediate click feedback also applies to cards; network loading remains managed by adminUi.
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    document.addEventListener('pointerdown', event => {
        if (reduced.matches || event.button !== 0) return;
        const control = event.target.closest('.admin-shell .btn, .stb-icon, .stb-role, .stb-avatar-button, .stb-search-pill, .stb-menu-link, .admin-shell a.sd-kpi, .admin-shell .admin-nav-link');
        if (!control || control.disabled || control.getAttribute('aria-disabled') === 'true') return;
        const rect = control.getBoundingClientRect();
        const wrap = document.createElement('span'); wrap.className = 'stb-ripple-wrap'; wrap.setAttribute('aria-hidden','true');
        const wave = document.createElement('span'); wave.className = 'stb-ripple';
        const size = Math.max(rect.width, rect.height) * 2;
        wave.style.width = wave.style.height = `${size}px`;
        wave.style.left = `${event.clientX - rect.left - size / 2}px`;
        wave.style.top = `${event.clientY - rect.top - size / 2}px`;
        wrap.append(wave); control.append(wrap);
        setTimeout(() => wrap.remove(), 650);
    }, {passive:true});
})();
