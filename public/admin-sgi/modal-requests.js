/* One short-lived, in-memory prefetch, consumed once to avoid reusing edited form data. */
(() => {
    let prepared = null;
    const lifetime = 15000;

    function canPrepare(url) {
        const target = new URL(url, location.href);
        return target.origin === location.origin && /^\/admin\/(categories|modeles|awards|about-sections|temoignages|stylistes)\/(create|\d+\/edit)$/.test(target.pathname);
    }

    async function load(url, signal) {
        const response = await fetch(url, {
            signal, cache: 'no-store',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-Admin-Modal': '1', 'Accept': 'text/html' },
        });
        if (!response.ok) throw new Error('Impossible de charger le formulaire.');
        return response.text();
    }

    function clear() {
        prepared?.controller.abort();
        prepared = null;
    }

    function warm(url) {
        if (!canPrepare(url)) return;
        if (prepared?.url === url && Date.now() - prepared.startedAt < lifetime) return;
        clear();
        const entry = { url, startedAt: Date.now(), controller: new AbortController() };
        entry.promise = load(url, entry.controller.signal);
        prepared = entry;
        // Hover failures are silent; clicking still gets a fresh request and normal error feedback.
        entry.promise.catch(() => { if (prepared === entry) prepared = null; });
    }

    function take(url) {
        if (!prepared || prepared.url !== url) return null;
        if (Date.now() - prepared.startedAt >= lifetime || prepared.controller.signal.aborted) {
            clear();
            return null;
        }
        const entry = prepared;
        prepared = null;
        return entry;
    }

    window.adminModalRequests = { load, warm, take, clear, canPrepare };
    window.addEventListener('pagehide', clear);
})();
