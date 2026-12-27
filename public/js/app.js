/* ExperiencedFreshers.com — shared UI behaviour for the public site and the portals.
   Presentation only: it never changes what a form sends. */
(function () {
    'use strict';
    const $$ = (sel, root) => Array.from((root || document).querySelectorAll(sel));

    /* Mark labels of mandatory fields with an asterisk */
    $$('input[required], select[required], textarea[required]').forEach(function (field) {
        if (!field.id || field.type === 'hidden') return;
        const label = document.querySelector('label[for="' + field.id + '"]');
        if (label && !label.classList.contains('form-check-label')) label.classList.add('required');
    });

    /* Show / hide password buttons */
    $$('input[type=password]').forEach(function (input) {
        if (input.dataset.noToggle !== undefined) return;
        const wrap = document.createElement('div');
        wrap.className = 'position-relative';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);
        input.style.paddingRight = '2.6rem';
        const fb = wrap.nextElementSibling;
        if (fb && fb.classList.contains('invalid-feedback') && input.classList.contains('is-invalid')) fb.classList.add('d-block');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'pw-toggle';
        btn.setAttribute('aria-label', 'Show password');
        btn.innerHTML = '<i class="bi bi-eye"></i>';
        btn.addEventListener('click', function () {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
        wrap.appendChild(btn);
    });

    /* Tables: copy each column heading onto its cells so rows can stack as cards on phones */
    $$('.portal-content table.table').forEach(function (table) {
        const heads = $$('thead th', table).map(th => th.textContent.trim());
        if (!heads.length) return;
        table.classList.add('table-stack');
        $$('tbody tr', table).forEach(function (tr) {
            let col = 0;
            Array.from(tr.children).forEach(function (td) {
                if (heads[col] && !td.hasAttribute('colspan')) td.setAttribute('data-label', heads[col]);
                col += parseInt(td.getAttribute('colspan') || '1', 10);
            });
        });
    });

    /* Confirmation dialog for destructive actions: <form data-confirm="Message"> */
    const modalEl = document.getElementById('confirmModal');
    let pendingForm = null;
    if (modalEl && window.bootstrap) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalEl.querySelector('[data-confirm-ok]').addEventListener('click', function () {
            const form = pendingForm;
            pendingForm = null;
            modal.hide();
            if (form) { form.dataset.confirmed = '1'; startLoading(form, form.querySelector('[type=submit], button:not([type])')); form.submit(); }
        });
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form.dataset.confirm || form.dataset.confirmed) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            pendingForm = form;
            modalEl.querySelector('[data-confirm-text]').textContent = form.dataset.confirm;
            modalEl.querySelector('[data-confirm-ok]').textContent = form.dataset.confirmButton || 'Yes, continue';
            modal.show();
        }, true);
    } else {
        document.addEventListener('submit', function (e) {
            if (e.target.dataset.confirm && !window.confirm(e.target.dataset.confirm)) e.preventDefault();
        }, true);
    }

    /* Loading state on the button that submitted a form */
    function startLoading(form, btn) {
        if (!btn || btn.dataset.noLoading !== undefined || form.target === '_blank' || form.method.toLowerCase() === 'get') return;
        // Disable after the browser has collected the form data, so the button's own value is still sent
        setTimeout(function () {
            btn.disabled = true;
            btn.dataset.originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>' + (btn.textContent.trim() || '');
        }, 0);
        // Safety net for responses that don't navigate away (downloads, validation in another tab)
        setTimeout(function () { if (btn.dataset.originalHtml) { btn.disabled = false; btn.innerHTML = btn.dataset.originalHtml; delete btn.dataset.originalHtml; } }, 8000);
    }
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        startLoading(e.target, e.submitter || e.target.querySelector('[type=submit], button:not([type])'));
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) $$('[data-original-html]').forEach(function (b) { b.disabled = false; b.innerHTML = b.dataset.originalHtml; delete b.dataset.originalHtml; });
    });

    /* Auto-hide toasts */
    if (window.bootstrap) $$('.ef-toast').forEach(t => bootstrap.Toast.getOrCreateInstance(t).show());

    /* Portal sidebar on small screens */
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        const toggle = open => { document.body.classList.toggle('sidebar-open', open); };
        $$('[data-sidebar-open]').forEach(b => b.addEventListener('click', () => toggle(true)));
        $$('[data-sidebar-close]').forEach(b => b.addEventListener('click', () => toggle(false)));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
    }
})();
