const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');

function setup() {
    const calls = [];
    let now = 0;
    const context = {
        AbortController, URL, Date: { now: () => now }, addEventListener() {},
        location: { href: 'https://example.test/admin/modeles', origin: 'https://example.test' },
        fetch(url, options) {
            return new Promise((resolve, reject) => calls.push({ url, options, resolve, reject }));
        },
    };
    context.window = context;
    vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../../public/admin-sgi/modal-requests.js'), 'utf8'), context);
    return { api: context.adminModalRequests, calls, advance: value => { now += value; } };
}

test('a prefetched form is requested once and consumed once, without persistent stale state', async () => {
    const { api, calls } = setup();
    const url = 'https://example.test/admin/modeles/create';
    api.warm(url); api.warm(url);
    assert.equal(calls.length, 1);
    assert.equal(calls[0].options.headers['X-Admin-Modal'], '1');
    assert.equal(calls[0].options.cache, 'no-store');
    const prepared = api.take(url);
    calls[0].resolve({ ok: true, text: async () => '<div>Fresh form</div>' });
    assert.equal(await prepared.promise, '<div>Fresh form</div>');
    assert.equal(api.take(url), null);
    api.warm(url);
    assert.equal(calls.length, 2);
});

test('expired or superseded form prefetches are aborted', () => {
    const { api, calls, advance } = setup();
    const first = 'https://example.test/admin/modeles/create';
    api.warm(first);
    api.warm('https://example.test/admin/categories/create');
    assert.equal(calls[0].options.signal.aborted, true);
    advance(15001);
    assert.equal(api.take('https://example.test/admin/categories/create'), null);
    assert.equal(calls[1].options.signal.aborted, true);
});

test('detail pages that can mark messages read and foreign origins are never prefetched', () => {
    const { api, calls } = setup();
    for (const url of ['https://example.test/admin/contacts/1', 'https://example.test/admin/commandes/1', 'https://elsewhere.test/admin/modeles/create']) {
        api.warm(url);
    }
    assert.equal(calls.length, 0);
});

test('a failed prefetch does not prevent a fresh explicit request', async () => {
    const { api, calls } = setup();
    const url = 'https://example.test/admin/modeles/create';
    api.warm(url);
    calls[0].reject(new Error('Connection lost'));
    await new Promise(setImmediate);
    assert.equal(api.take(url), null);
    const loaded = api.load(url, new AbortController().signal);
    calls[1].resolve({ ok: true, text: async () => '<div>Recovered</div>' });
    assert.equal(await loaded, '<div>Recovered</div>');
});
