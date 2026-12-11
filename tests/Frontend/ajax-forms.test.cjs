const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function setup({ action = '/admin/categories', method = 'post', confirm = false, confirmed = true } = {}) {
    const attributes = new Map();
    const fields = [];
    const messages = [];
    const requests = [];
    const installs = [];
    const redirects = [];
    let submit;
    let responder = async () => ({ ok: true, status: 200, text: async () => '<main></main>', json: async () => ({ message: 'Enregistré.', redirect: '/admin/categories' }) });
    const field = name => ({ name, value: 'Valeur conservée', classList: { add() {}, remove() {} },
        getAttribute: name => attributes.get(name), setAttribute: (name, value) => attributes.set(name, value),
        removeAttribute: name => attributes.delete(name), after: node => fields.push(node), focus() { this.focused = true; } });
    const input = field('libelle');
    const button = { ...field('save'), value: 'continue', disabled: false, getAttribute: () => null };
    class Form {
        constructor() { this.action = `https://example.test${action}`; this.method = method; this.dataset = {}; this.elements = [input, button]; }
        hasAttribute(name) { return name === 'data-confirm' && confirm; }
        querySelectorAll() { return []; }
        setAttribute() {} removeAttribute() {}
        submit() { throw new Error('Native submission is forbidden'); }
    }
    class Data extends Map {
        constructor() { super([['_token', 'csrf'], ['libelle', input.value]]); }
        append(key, value) { this.set(key, value); }
    }
    const form = new Form();
    const page = { inModal: () => false, progress() {}, install(doc, url) { installs.push(url); } };
    const context = {
        document: { body: { classList: { contains: () => true } },
            addEventListener(name, fn) { if (name === 'submit') submit = fn; },
            querySelector: () => ({ content: 'csrf' }), getElementById: () => null,
            createElement: () => ({ dataset: {} }),
        },
        HTMLFormElement: Form, FormData: Data, AbortController, URL, TypeError,
        DOMParser: class { parseFromString() { return { querySelector: () => ({}) }; } },
        location: { href: 'https://example.test/admin/categories', origin: 'https://example.test', assign: url => redirects.push(url) },
        adminPage: page,
        adminUi: { startForm: () => { button.disabled = true; return () => { button.disabled = false; }; }, rememberMessage: message => messages.push({ type: 'queued', message }) },
        adminConfirm: async () => confirmed,
        adminAlert: async (message, type = 'error') => messages.push({ message, type }),
        adminToast: message => messages.push({ message, type: 'success' }),
        fetch: async (url, options) => { requests.push({ url, options }); return responder(url, options); },
        setTimeout: () => 1, clearTimeout() {},
    };
    context.window = context;
    vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../../public/admin-sgi/ajax-forms.js'), 'utf8'), context);
    return { form, input, button, messages, requests, installs, redirects,
        respond: fn => { responder = fn; },
        submit: () => submit({ target: form, submitter: button, preventDefault() {} }),
    };
}

test('standalone actions submit JSON requests with CSRF, preserve submitter and refresh content', async () => {
    const state = setup();
    await state.submit();
    assert.equal(state.requests.length, 2);
    const { options } = state.requests[0];
    assert.equal(options.method, 'POST');
    assert.equal(options.headers.Accept, 'application/json');
    assert.equal(options.headers['X-CSRF-TOKEN'], 'csrf');
    assert.equal(options.body.get('save'), 'continue');
    assert.equal(state.installs.length, 1);
    assert.equal(state.messages[0].type, 'success');
    assert.equal(state.button.disabled, false);
});

test('cancelling a confirmation sends no request and releases the form', async () => {
    const state = setup({ confirm: true, confirmed: false });
    await state.submit();
    assert.equal(state.requests.length, 0);
    assert.equal(state.form.dataset.busy, undefined);
    assert.equal(state.button.disabled, false);
});

test('server validation retains input, focuses the failing field and re-enables submission', async () => {
    const state = setup();
    state.respond(async () => ({ ok: false, status: 422, json: async () => ({ errors: { libelle: ['Libellé déjà utilisé.'] } }) }));
    await state.submit();
    assert.equal(state.messages[0].message, 'Libellé déjà utilisé.');
    assert.equal(state.messages[0].type, 'error');
    assert.equal(state.input.value, 'Valeur conservée');
    assert.equal(state.input.focused, true);
    assert.equal(state.button.disabled, false);
    assert.equal(state.installs.length, 0);
});

test('login submits through AJAX and follows the JSON destination only on success', async () => {
    const state = setup({ action: '/admin/login' });
    state.respond(async () => ({ ok: true, status: 200, json: async () => ({ message: 'Connexion réussie.', redirect: '/admin/dashboard' }) }));
    await state.submit();
    assert.deepEqual(state.redirects, ['https://example.test/admin/dashboard']);
    assert.equal(state.messages[0].type, 'queued');
    assert.equal(state.requests.length, 1);
});

test('expired sessions and unexpected HTML never trigger a success or a redirect', async () => {
    for (const status of [401, 419, 500, 200]) {
        const state = setup({ action: '/admin/login' });
        state.respond(async () => ({ ok: status === 200, status, json: async () => { throw new Error('HTML'); } }));
        await state.submit();
        assert.equal(state.messages[0].type, 'error');
        assert.equal(state.redirects.length, 0);
        assert.equal(state.button.disabled, false);
    }
});

test('double submissions cannot send a second mutation while the first is pending', async () => {
    const state = setup({ action: '/admin/login' });
    let finish;
    state.respond(() => new Promise(resolve => { finish = resolve; }));
    const pending = state.submit();
    await state.submit();
    assert.equal(state.requests.length, 1);
    finish({ ok: true, status: 200, json: async () => ({ message: 'Connexion réussie.', redirect: '/admin/dashboard' }) });
    await pending;
    assert.equal(state.form.dataset.busy, undefined);
});

test('GET filters serialize their values in an AJAX URL and never send a request body', async () => {
    const state = setup({ method: 'get' });
    state.respond(async () => ({ ok: true, text: async () => '<main></main>' }));
    await state.submit();
    assert.equal(state.requests.length, 1);
    assert.equal(new URL(state.requests[0].url).searchParams.get('libelle'), 'Valeur conservée');
    assert.equal(state.requests[0].options.body, undefined);
    assert.equal(state.installs.length, 1);
    assert.equal(state.messages.length, 0);
});

test('a refresh failure after saving is a warning and never resubmits the mutation', async () => {
    const state = setup();
    state.respond(async (_url, options) => {
        if (options.method === 'POST') return { ok: true, json: async () => ({ message: 'Enregistré.' }) };
        throw new TypeError('Connexion interrompue.');
    });
    await state.submit();
    assert.deepEqual(state.messages.map(message => message.type), ['success', 'warning']);
    assert.equal(state.requests.length, 2);
    assert.equal(state.button.disabled, false);
});
