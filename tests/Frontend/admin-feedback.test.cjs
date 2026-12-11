const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function setup() {
    const events = {};
    const messages = [];
    const storage = new Map();
    const context = {
        document: { body: { classList: { contains: () => true } }, querySelector: () => null, addEventListener(name, fn, capture) { (events[name] ||= []).push({ fn, capture }); } },
        Swal: { fire(options) { messages.push(options); return Promise.resolve({ isConfirmed: context.confirmed }); } },
        sessionStorage: { getItem: key => storage.get(key), setItem: (key, value) => storage.set(key, value), removeItem: key => storage.delete(key) },
        addEventListener() {}, setTimeout() {}, location: { href: 'https://example.test/admin', origin: 'https://example.test' },
        URL, HTMLFormElement: class {}, confirmed: false,
    };
    context.window = context;
    vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../../public/admin-sgi/feedback.js'), 'utf8'), context);
    return { context, events, messages };
}

function button(disabled = false) {
    const attributes = new Map();
    const classes = new Set();
    return {
        disabled, tagName: 'BUTTON', type: 'submit', innerHTML: '<i>icon</i> Enregistrer',
        getAttribute: name => attributes.has(name) ? attributes.get(name) : null,
        setAttribute: (name, value) => attributes.set(name, value), removeAttribute: name => attributes.delete(name),
        classList: { add: value => classes.add(value), remove: value => classes.delete(value), contains: value => classes.has(value) },
        closest(selector) { return selector === '.swal2-container' ? null : this; },
    };
}

test('loading covers all form submitters and restores original disabled and accessibility states', () => {
    const { context } = setup();
    const primary = button();
    const externalFooter = button(true);
    primary.setAttribute('aria-busy', 'false');
    const input = { tagName: 'INPUT', type: 'text', disabled: false, value: 'preserve payload' };
    const release = context.adminUi.startForm({ elements: [primary, externalFooter, input] }, primary);
    assert.equal(primary.disabled, true);
    assert.equal(primary.getAttribute('aria-busy'), 'true');
    assert.equal(primary.classList.contains('admin-button-loading'), true);
    assert.equal(input.disabled, false);
    assert.equal(primary.innerHTML, '<i>icon</i> Enregistrer');
    release(); release();
    assert.equal(primary.disabled, false);
    assert.equal(primary.getAttribute('aria-busy'), 'false');
    assert.equal(primary.getAttribute('aria-disabled'), null);
    assert.equal(externalFooter.disabled, true);
    assert.equal(primary.classList.contains('admin-button-loading'), false);
});

test('a second click on an active action is blocked before another handler can submit', () => {
    const { context, events } = setup();
    const control = button();
    context.adminUi.startButton(control);
    let prevented = false;
    let stopped = false;
    events.click.find(event => event.capture).fn({ target: control, button: 0,
        preventDefault() { prevented = true; }, stopImmediatePropagation() { stopped = true; } });
    assert.equal(prevented, true);
    assert.equal(stopped, true);
});

test('SweetAlert cancellation and acceptance produce distinct confirmation results', async () => {
    const { context, messages } = setup();
    assert.equal(await context.adminConfirm(), false);
    assert.equal(messages.at(-1).focusCancel, true);
    context.confirmed = true;
    assert.equal(await context.adminConfirm(), true);
    assert.equal(messages.at(-1).confirmButtonText, 'Oui, supprimer');
});

test('messages are passed as text to Swal.fire, never as injected HTML', () => {
    const { context, messages } = setup();
    context.adminAlert('<img src=x onerror=alert(1)>');
    assert.equal(messages.at(-1).text, '<img src=x onerror=alert(1)>');
    assert.equal(messages.at(-1).html, undefined);
    context.adminToast('Enregistrement effectué.');
    assert.equal(messages.at(-1).toast, true);
    assert.equal(messages.at(-1).icon, 'success');
});

test('status confirmations use activation wording while preserving deletion defaults', async () => {
    const { context, messages } = setup();
    await context.adminConfirm('Activer la catégorie « Couple » ?', {
        title: 'Activer la catégorie', confirmButtonText: 'Oui, activer',
        confirmButtonColor: '#278556', icon: 'question',
    });
    assert.equal(messages.at(-1).title, 'Activer la catégorie');
    assert.equal(messages.at(-1).confirmButtonText, 'Oui, activer');
    assert.equal(messages.at(-1).icon, 'question');
    await context.adminConfirm();
    assert.equal(messages.at(-1).confirmButtonText, 'Oui, supprimer');
});
