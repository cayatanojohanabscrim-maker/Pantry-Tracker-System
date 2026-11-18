'use strict';

document.addEventListener('click', event => {
    const button = event.target.closest('[data-password-toggle]');
    if (!button) return;
    const input = document.getElementById(button.dataset.passwordToggle);
    input.type = input.type === 'password' ? 'text' : 'password';
    const hidden = input.type === 'password';
    button.setAttribute('aria-label', hidden ? 'Show password' : 'Hide password');
    button.setAttribute('aria-pressed', String(!hidden));
    button.querySelector('i')?.classList.toggle('bi-eye-slash', !hidden);
    button.querySelector('i')?.classList.toggle('bi-eye', hidden);
});

document.addEventListener('input', event => {
    const meter = document.querySelector('[data-strength]');
    if (!meter || event.target.name !== 'password') return;
    const value = event.target.value;
    meter.value = [value.length >= 8, /[a-z]/.test(value), /[A-Z]/.test(value), /[0-9]/.test(value)].filter(Boolean).length;
});

document.addEventListener('submit', async event => {
    const form = event.target.closest('[data-auth-form]');
    if (!form) return;
    event.preventDefault();
    const button = form.querySelector('button[type=submit], button:not([type])');
    const message = form.querySelector('[data-form-message]');
    const label = button.textContent;
    const spinner = document.createElement('span');
    spinner.className = 'spinner-border spinner-border-sm';
    spinner.setAttribute('aria-label', 'Submitting');
    button.disabled = true;
    button.replaceChildren(spinner);
    message.textContent = '';
    form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
            body: new FormData(form),
        });
        const result = await response.json();
        if (response.ok) {
            location.assign(result.data.url);
            return;
        }
        for (const [name, errors] of Object.entries(result.errors || {})) {
            const input = form.elements.namedItem(name);
            if (!input) continue;
            const node = document.createElement('small');
            node.dataset.fieldError = '';
            node.className = 'text-danger d-block';
            node.textContent = errors[0];
            (input.closest('.input-group') || input).after(node);
        }
        if (!result.errors) message.textContent = result.message || 'The request failed.';
    } catch {
        message.textContent = 'Unable to contact the server. Try again.';
    } finally {
        button.textContent = label;
        button.disabled = false;
    }
});

(() => {
    document.addEventListener('change', event => {
        if (event.target.id !== 'donations-item_id') return;
        for (const level of event.target.form.querySelectorAll('[data-level-for]')) {
            level.hidden = level.dataset.levelFor !== event.target.value;
        }
    });
    const content = document.getElementById('app-content');
    if (!content) return;

    const progress = document.getElementById('progress');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const modal = id => document.getElementById(id);
    let navigation;
    let searchTimer;
    let chart;
    let parentForm;

    function show(element) {
        if (!element.open) element.showModal();
    }

    function hide(element) {
        if (element.open) element.close();
    }

    function dialog(id, title, message, type) {
        const element = modal(id);
        element.querySelector('.modal-title').textContent = title;
        element.dataset.notice = type;
        const icon = element.querySelector('[data-notice-icon]');
        const glyph = {success:'check-circle', danger:'exclamation-octagon', warning:'exclamation-triangle', info:'info-circle'}[type];
        icon.className = 'notice-icon notice-' + type + ' bi bi-' + glyph;
        element.querySelector('.notice-message').textContent = message || (title === 'Sign out of your account?' ? 'You can sign in again at any time.' : 'Confirm to continue.');
        const button = element.querySelector('[data-modal-action]');
        button.className = 'btn btn-' + (id === 'confirmModal' && type === 'danger' ? 'danger' : 'primary');
        button.textContent = id === 'alertModal' ? 'OK' : type === 'danger' ? 'Delete' : title.startsWith('Sign out') ? 'Sign out' : 'Continue';
        return new Promise(resolve => {
            let accepted = false;
            button.onclick = () => { accepted = true; element.close(); };
            element.addEventListener('close', () => { button.onclick = null; resolve(accepted); }, {once:true});
            show(element);
        });
    }

    const App = window.App = {
        async confirm(title, message, danger = false) {
            return dialog('confirmModal', title, message, danger ? 'danger' : 'info');
        },
        async alert(title, message, type = 'danger') {
            return dialog('alertModal', title, message, type);
        },
        async http(url, options = {}) {
            const mutation = options.method && options.method !== 'GET';
            let response;
            try {
                response = await fetch(url, {
                    ...options,
                    headers: {
                        'X-Requested-With':'XMLHttpRequest',
                        'Accept': mutation ? 'application/json' : 'text/html, application/json;q=0.9',
                        ...(mutation ? {'X-CSRF-TOKEN':token} : {}),
                    },
                });
            } catch (error) {
                if (error.name !== 'AbortError') await App.alert('Connection error', 'Could not reach the pantry server.');
                return;
            }

            if (response.ok || response.status === 422) return response;
            const data = response.headers.get('Content-Type')?.includes('json') ? await response.json() : {};
            if (response.status === 401 || new URL(response.url).pathname === '/login') {
                await App.alert('Sign in again', data.message || 'Your session has expired.', 'warning');
                location.assign(document.body.dataset.loginUrl);
            } else if (response.status === 419) {
                const refresh = await App.confirm('Session token expired', 'Confirm to refresh this page.');
                if (refresh) location.reload();
            } else {
                await App.alert(
                    response.status === 403 ? 'Permission denied' : response.status === 429 ? 'Try again shortly' : 'Request failed',
                    data.message || 'The request could not be completed.',
                );
            }
        },
        async openForm(url, title) {
            const element = modal('formModal');
            const body = element.querySelector('[data-modal-body]');
            element.querySelector('.modal-title').textContent = title;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border';
            spinner.setAttribute('role','status');
            body.replaceChildren(spinner);
            show(element);
            const response = await App.http(url);
            if (!response?.ok) { await hide(element); return; }
            const page = parse(await response.text());
            const fragment = page.querySelector('[data-page-title]');
            if (!fragment || !element.open) { await hide(element); return; }
            const form = fragment.querySelector('form');
            if (form) {
                const cancel = [...form.querySelectorAll('a')].find(a => a.textContent.trim() === 'Cancel');
                if (cancel) {
                    const cancelButton = document.createElement('button');
                    cancelButton.type = 'button';
                    cancelButton.className = cancel.className;
                    cancelButton.textContent = cancel.textContent;
                    cancelButton.dataset.closeDialog = '';
                    cancel.replaceWith(cancelButton);
                }
            }
            body.replaceChildren(...fragment.childNodes);
            body.querySelector('input:not([type=hidden]), select, textarea')?.focus();
        },
    };

    function parse(html) {
        return new DOMParser().parseFromString(html, 'text/html');
    }

    function markNavigation(url) {
        const path = new URL(url, location.href).pathname;
        document.querySelectorAll('[data-nav]').forEach(link => {
            const active = new URL(link.href).pathname === path;
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current','page');
            else link.removeAttribute('aria-current');
        });
    }

    async function navigate(url, {historyMode='push', preserveScroll=false} = {}) {
        navigation?.abort();
        const controller = new AbortController();
        navigation = controller;
        progress.hidden = false;
        content.setAttribute('aria-busy','true');
        try {
            const response = await App.http(url, {signal:controller.signal});
            if (!response?.ok || controller.signal.aborted) return;
            const fragment = parse(await response.text()).querySelector('[data-page-title]');
            if (!fragment || controller.signal.aborted) return;
            const target = new URL(url, location.href);
            const lastPage = Number(response.headers.get('X-Last-Page'));
            if (lastPage >= 1 && Number(target.searchParams.get('page')) > lastPage) {
                if (lastPage === 1) target.searchParams.delete('page');
                else target.searchParams.set('page', lastPage);
                await navigate(target.href, {historyMode:'replace', preserveScroll});
                return;
            }
            const search = document.activeElement?.matches('#app-content input[name=search]') ? document.activeElement : null;
            const caret = search?.selectionStart;
            chart?.destroy();
            chart = null;
            content.replaceChildren(fragment);
            if (search) {
                const replacement = content.querySelector('input[name=search]');
                replacement?.focus({preventScroll:true});
                if (caret !== null && caret !== undefined) replacement?.setSelectionRange(caret, caret);
            }
            const title = fragment.dataset.pageTitle;
            document.title = title + ' · Community Pantry';
            document.getElementById('page-title').textContent = title;
            const count = response.headers.get('X-Low-Stock');
            if (count !== null) document.getElementById('low-stock-count').textContent = count;
            if (historyMode === 'push' && target.href !== location.href) history.pushState(null,'',target);
            if (historyMode === 'replace') history.replaceState(null,'',target);
            markNavigation(target);
            if (!preserveScroll) window.scrollTo(0,0);
            document.dispatchEvent(new Event('app:loaded'));
        } finally {
            if (navigation === controller) {
                content.removeAttribute('aria-busy');
                progress.hidden = true;
            }
        }
    }

    function filter(form) {
        const url = new URL(form.action || location.href);
        url.search = new URLSearchParams(new FormData(form));
        navigate(url.href);
    }

    function validation(form, errors) {
        form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
        form.querySelectorAll('[aria-invalid]').forEach(node => node.removeAttribute('aria-invalid'));
        let first;
        for (const [name, messages] of Object.entries(errors)) {
            const field = form.elements.namedItem(name);
            if (!(field instanceof HTMLElement)) continue;
            first ||= field;
            field.setAttribute('aria-invalid','true');
            const error = document.createElement('small');
            error.className = 'd-block text-danger';
            error.dataset.fieldError = '';
            error.textContent = messages[0];
            field.after(error);
        }
        first?.focus();
    }

    async function mutate(url, method, body, form) {
        const response = await App.http(url, {method, body});
        if (!response) return;
        const data = await response.json();
        if (response.status === 422) {
            if (form && data.errors) validation(form, data.errors);
            else await App.alert('Check the form', data.message);
            return;
        }
        if (form?.matches('[data-logout]')) { location.assign(data.data.url); return; }
        if (parentForm && data.data?.donor) {
            const saved = parentForm;
            parentForm = null;
            restoreParent(saved);
            const donor = data.data.donor;
            saved.body.querySelector('[name=donor_id]').add(new Option(donor.name, donor.id, true, true));
            await App.alert('Success', data.message, 'success');
            return;
        }
        await hide(modal('formModal'));
        const notice = App.alert('Success', data.message, 'success');
        await navigate(location.href, {historyMode:'none',preserveScroll:true});
        await notice;
    }

    function restoreParent(saved) {
        const element = modal('formModal');
        element.querySelector('.modal-title').textContent = saved.title;
        saved.body.replaceChildren(...saved.nodes);
        show(element);
        saved.body.querySelector('[name=donor_id]')?.focus();
    }

    modal('formModal').addEventListener('close', () => {
        if (!parentForm) return;
        const saved = parentForm;
        parentForm = null;
        restoreParent(saved);
    });

    document.addEventListener('click', async event => {
        const close = event.target.closest('[data-close-dialog]');
        if (close) {
            close.closest('dialog').close();
            return;
        }
        if (event.target.closest('[data-sidebar-toggle]')) document.body.classList.toggle('sidebar-collapsed');
        const remove = event.target.closest('[data-delete-url]');
        if (remove) {
            event.preventDefault();
            if (await App.confirm(remove.dataset.confirmTitle || 'Delete this record?', remove.dataset.confirmMessage || 'This permanently removes the record from the list.', true)) {
                await mutate(remove.dataset.deleteUrl,'DELETE');
            }
            return;
        }
        let link = event.target.closest('a[href]');
        if (!link && !event.target.closest('button, input, select, textarea, label, [contenteditable]')) {
            const row = event.target.closest('.stock-table tbody tr');
            if (row && !window.getSelection()?.toString()) {
                link = row.querySelector('a[data-modal-url]');
            }
        }
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download') || link.hasAttribute('data-no-ajax')) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin || url.hash || !/^https?:$/.test(url.protocol)) return;
        event.preventDefault();

        if (url.pathname.endsWith('/reports/export')) {
            const response = await App.http(url);
            if (!response?.ok) return;
            const download = document.createElement('a');
            download.href = URL.createObjectURL(await response.blob());
            download.download = 'donation-history.csv';
            download.click();
            setTimeout(() => URL.revokeObjectURL(download.href), 1000);
        } else if (link.dataset.modalUrl || /\/(items|categories|donors|donations|users)\/(create|\d+(\/edit)?)$/.test(url.pathname)) {
            if (link.closest('#formModal') && url.pathname.endsWith('/donors/create')) {
                const element = modal('formModal');
                const body = element.querySelector('[data-modal-body]');
                parentForm = {body, nodes:[...body.childNodes], title:element.querySelector('.modal-title').textContent};
            }
            await App.openForm(link.dataset.modalUrl || url.href, link.getAttribute('aria-label') || link.textContent.trim() || 'Record details');
        } else {
            bootstrap.Offcanvas.getInstance(document.getElementById('sidebar'))?.hide();
            navigate(url.href);
        }
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (form.matches('[data-auth-form]')) return;
        event.preventDefault();
        if (form.method.toUpperCase() === 'GET') { filter(form); return; }
        if (form.dataset.pending || !form.reportValidity()) return;
        form.dataset.pending = 'true';
        const button = event.submitter;
        if (button) button.disabled = true;
        try {
            const data = new FormData(form);
            const title = form.dataset.confirmTitle || (data.get('_method') ? 'Save these changes?' : 'Add this record?');
            if (!await App.confirm(title, form.dataset.confirmMessage)) return;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm ms-2';
            button?.append(spinner);
            try { await mutate(form.action,'POST',data,form); } finally { spinner.remove(); }
        } finally {
            delete form.dataset.pending;
            if (button) button.disabled = false;
        }
    });
    document.addEventListener('input', event => {
        if (!event.target.matches('#app-content form input[name=search]')) return;
        const form = event.target.form;
        clearTimeout(searchTimer);
        if (form.matches('[data-auto-filter]')) navigation?.abort();
        searchTimer = setTimeout(() => { if (form.isConnected) filter(form); }, 300);
    });
    document.addEventListener('change', event => {
        if (!event.target.matches('#app-content form[data-auto-filter] select')) return;
        clearTimeout(searchTimer);
        filter(event.target.form);
    });
    window.addEventListener('popstate', () => navigate(location.href, {historyMode:'none'}));
    document.addEventListener('app:loaded', () => {
        const canvas = content.querySelector('#monthlyChart[data-labels]');
        if (!canvas || !window.Chart) return;
        chart = new Chart(canvas, {
            type:'bar',
            data:{labels:JSON.parse(canvas.dataset.labels),datasets:[{label:'Units donated',data:JSON.parse(canvas.dataset.values),backgroundColor:getComputedStyle(canvas).getPropertyValue('--ink').trim()}]},
            options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}},
        });
    });
    markNavigation(location.href);
    document.dispatchEvent(new Event('app:loaded'));
    const initial = document.getElementById('initial-form');
    if (initial) {
        const formUrl = location.href;
        const title = initial.content.firstElementChild.dataset.pageTitle;
        navigate(initial.dataset.list, {historyMode:'replace'}).then(() => App.openForm(formUrl,title));
    }
})();
