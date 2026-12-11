/* Shared SweetAlert2 feedback for every form on the public site and administration. */
(() => {
    const Swal = window.Swal || window.Sweetalert2;
    if (!Swal?.fire) return;
    window.Swal = Swal;
    const states = new Map();

    function startButton(button) {
        if (!button || !['BUTTON', 'A', 'INPUT'].includes(button.tagName) || states.has(button)) return () => {};
        const state = {
            disabled: button.disabled,
            busy: button.getAttribute('aria-busy'),
            ariaDisabled: button.getAttribute('aria-disabled'),
        };
        states.set(button, state);
        button.classList.add('admin-button-loading');
        button.setAttribute('aria-busy', 'true');
        button.setAttribute('aria-disabled', 'true');
        if ('disabled' in button) button.disabled = true;
        let finished = false;
        return () => {
            if (finished) return;
            finished = true;
            stopButton(button);
        };
    }

    function stopButton(button) {
        const state = states.get(button);
        if (!state) return;
        button.classList.remove('admin-button-loading');
        for (const [attribute, value] of [['aria-busy', state.busy], ['aria-disabled', state.ariaDisabled]]) {
            if (value === null) button.removeAttribute(attribute);
            else button.setAttribute(attribute, value);
        }
        if ('disabled' in button) button.disabled = state.disabled;
        states.delete(button);
    }

    function startForm(form, submitter) {
        const buttons = new Set([...form.elements].filter(element =>
            (element.tagName === 'BUTTON' || element.tagName === 'INPUT') && ['submit', 'image'].includes(element.type)
        ));
        if (submitter) buttons.add(submitter);
        const releases = [...buttons].map(startButton);
        return () => releases.forEach(release => release());
    }

    function restoreModalFocus() {
        const modal = document.querySelector('#admin-modal.show');
        if (modal && window.jQuery) {
            document.body.classList.add('modal-open');
            window.jQuery(modal).data('bs.modal')?._enforceFocus();
        }
    }
    const common = {
        heightAuto: false, scrollbarPadding: false,
        didOpen: () => window.jQuery?.(document).off('focusin.bs.modal'),
        didClose: restoreModalFocus,
    };
    window.adminAlert = (message, type = 'error', title) => Swal.fire({
        ...common, icon: type, title: title || (type === 'error' ? 'Action impossible' : 'Information'),
        text: String(message), confirmButtonText: 'Compris', confirmButtonColor: '#5b5fc7',
    });
    window.adminToast = (message, type = 'success') => Swal.fire({
        toast: true, position: 'top-end', icon: type, text: String(message),
        showConfirmButton: false, showCloseButton: true, closeButtonAriaLabel: 'Fermer',
        timer: type === 'error' ? 6000 : 4000, timerProgressBar: true,
    });
    window.adminConfirm = async (message = 'Voulez-vous vraiment supprimer cet élément ?', options = {}) => {
        const result = await Swal.fire({
            ...common, icon: options.icon || 'warning', title: options.title || 'Confirmer la suppression', text: message,
            showCancelButton: true, confirmButtonText: options.confirmButtonText || 'Oui, supprimer', cancelButtonText: 'Annuler',
            confirmButtonColor: options.confirmButtonColor || '#dc3545', cancelButtonColor: '#64748b', reverseButtons: true, focusCancel: true,
        });
        return result.isConfirmed === true;
    };
    window.adminUi = {
        startButton, stopButton, startForm,
        rememberMessage(message, type = 'success') {
            try { sessionStorage.setItem('sophis.admin.feedback', JSON.stringify({ message, type })); } catch (_) {}
        },
    };

    // Links are disabled only while navigating; modified clicks still open their normal tab.
    document.addEventListener('click', event => {
        const control = event.target.closest('a, button');
        if (!document.body?.classList.contains('admin-shell') || !control || control.closest('.swal2-container') || event.button > 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        if (states.has(control)) { event.preventDefault(); event.stopImmediatePropagation(); return; }
    }, true);
    document.addEventListener('click', event => {
        if (event.defaultPrevented) return;
        const control = event.target.closest('a, button');
        if (!document.body?.classList.contains('admin-shell') || !control || control.closest('.swal2-container') || control.disabled || control.hasAttribute('data-admin-modal') || control.hasAttribute('data-local-control')) return;
        if (event.button > 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        if (control.tagName === 'BUTTON' && control.form && control.type === 'submit') return;
        if (control.tagName === 'A') {
            const href = control.getAttribute('href');
            if (!href || href.startsWith('#')) return;
            const url = new URL(control.href, location.href);
            const release = startButton(control);
            const leaving = url.origin === location.origin && (!control.target || control.target === '_self') && !control.hasAttribute('download');
            setTimeout(release, leaving ? 20000 : 200);
        } else {
            // Local toggles and close buttons finish immediately; provide a brief click indicator.
            const release = startButton(control);
            setTimeout(release, 180);
        }
    });
    // Native constraints use the same warning dialog, including React forms.
    let invalidForm;
    document.addEventListener('invalid', event => {
        const field = event.target;
        if (!field.form) return;
        event.preventDefault();
        if (invalidForm === field.form) return;
        invalidForm = field.form;
        setTimeout(async () => {
            invalidForm = null;
            await adminAlert(field.validationMessage || 'Veuillez vérifier les champs du formulaire.', 'warning', 'Formulaire à vérifier');
            field.focus();
        }, 0);
    }, true);
    const reset = () => [...states.keys()].forEach(stopButton);
    window.addEventListener('pageshow', reset);
    window.addEventListener('pagehide', reset);
    window.addEventListener('afterprint', reset);

    const feedback = document.querySelector('[data-admin-feedback]');
    let errors = [];
    try { errors = JSON.parse(feedback?.dataset.errors || '[]'); } catch (_) {}
    let queued;
    try {
        queued = JSON.parse(sessionStorage.getItem('sophis.admin.feedback') || 'null');
        sessionStorage.removeItem('sophis.admin.feedback');
    } catch (_) {}
    if (errors.length) adminAlert(errors.join('\n'), 'error', 'Veuillez vérifier le formulaire');
    else if (feedback?.dataset.warning) adminAlert(feedback.dataset.warning, 'warning', 'Attention');
    else if (feedback?.dataset.error) adminAlert(feedback.dataset.error);
    else if (feedback?.dataset.success) adminToast(feedback.dataset.success);
    else if (queued?.message) {
        if (queued.type === 'success') adminToast(queued.message);
        else adminAlert(queued.message, ['warning', 'error', 'info'].includes(queued.type) ? queued.type : 'error');
    }
})();
