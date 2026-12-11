const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function setup() {
    const handlers = {};
    const messages = [];
    const status = { hidden: true, textContent: '', setAttribute() {} };
    const button = { disabled: false, textContent: 'Enregistrer les paramètres' };
    const form = {
        action: 'https://example.test/admin/settings', elements: [button],
        querySelector: () => status,
        querySelectorAll: selector => selector === 'input[type="file"]' ? [] : [button],
        addEventListener: (name, handler) => { handlers[name] = handler; },
        reportValidity: () => true, setAttribute() {}, removeAttribute() {},
    };
    class Request {
        constructor() { this.handlers = {}; this.upload = { addEventListener() {} }; Request.current = this; }
        addEventListener(name, handler) { this.handlers[name] = handler; }
        open() {} setRequestHeader() {} send() {}
        finish(event, code = 0, response = '') {
            this.status = code; this.responseText = response;
            this.handlers[event](); this.handlers.loadend();
        }
    }
    vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../../public/admin-sgi/settings.js'), 'utf8'), {
        document: { querySelector: () => form }, window: { adminAlert: message => messages.push({ message, type: 'error' }), adminToast: message => messages.push({ message, type: 'success' }) }, XMLHttpRequest: Request,
        FormData: class {}, URL,
    });
    handlers.submit({ preventDefault() {} });
    return { request: Request.current, status, button, messages, submit: () => handlers.submit({ preventDefault() {} }) };
}

test('a stalled upload times out and restores the save button for further action', () => {
    const state = setup();
    assert.equal(state.request.timeout, 120000);
    assert.equal(state.button.disabled, true);
    state.request.finish('timeout');
    assert.equal(state.button.disabled, false);
    assert.equal(state.button.textContent, 'Enregistrer les paramètres');
    assert.match(state.messages.at(-1).message, /deux minutes/);
    state.submit();
    assert.equal(state.button.disabled, true);
});

test('hosting upload limits and expired sessions produce visible errors', () => {
    for (const [code, response, message] of [[413, '', /taille/], [419, '', /session/], [200, '<html>Login</html>', /session/]]) {
        const state = setup();
        state.request.finish('load', code, response);
        assert.equal(state.button.disabled, false);
        assert.equal(state.status.hidden, true);
        assert.match(state.messages.at(-1).message, message);
    }
});

test('disk validation failures are shown and a successful save ends loading', () => {
    const failed = setup();
    failed.request.finish('load', 422, JSON.stringify({ errors: { logo: ['Stockage indisponible.'] } }));
    assert.match(failed.messages.at(-1).message, /Stockage indisponible/);
    assert.equal(failed.button.disabled, false);
    const saved = setup();
    saved.request.finish('load', 200, JSON.stringify({ message: 'Paramètres enregistrés.', images: {} }));
    assert.equal(saved.messages.at(-1).type, 'success');
    assert.equal(saved.messages.at(-1).message, 'Paramètres enregistrés.');
    assert.equal(saved.status.hidden, true);
    assert.equal(saved.button.disabled, false);
});
