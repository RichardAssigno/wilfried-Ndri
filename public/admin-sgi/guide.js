(() => {
    const guide = document.querySelector('[data-admin-guide]');
    if (!guide) return;
    const search = guide.querySelector('[data-guide-search]');
    const clear = guide.querySelector('[data-guide-clear]');
    const status = guide.querySelector('[data-guide-results]');
    const topics = [...guide.querySelectorAll('[data-guide-section]')];
    const links = [...guide.querySelectorAll('[data-guide-topic]')];
    const normalize = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('fr');
    const content = new Map(topics.map(topic => [topic, normalize(topic.textContent)]));
    let previousOpen;
    function filter() {
        const terms = normalize(search.value.trim()).split(/\s+/).filter(Boolean);
        if (terms.length && !previousOpen) previousOpen = new Map(topics.map(topic => [topic, topic.open]));
        let found = 0;
        topics.forEach(topic => {
            const match = terms.every(term => content.get(topic).includes(term));
            topic.hidden = !match;
            if (match) found++;
            if (terms.length && match) topic.open = true;
            else if (!terms.length && previousOpen) topic.open = previousOpen.get(topic);
        });
        links.forEach(link => {
            const topic = topics.find(topic => topic.dataset.guideSection === link.dataset.guideTopic);
            link.hidden = Boolean(topic?.hidden);
        });
        if (!terms.length) previousOpen = undefined;
        clear.hidden = !terms.length;
        guide.querySelector('[data-guide-empty]').hidden = found > 0;
        status.textContent = terms.length ? `${found} rubrique${found > 1 ? 's' : ''} trouvée${found > 1 ? 's' : ''}.` : `${topics.length} rubriques pour vous accompagner.`;
    }
    search.addEventListener('input', filter);
    clear.addEventListener('click', () => { search.value = ''; filter(); search.focus(); });
    links.forEach(link => link.addEventListener('click', () => {
        const topic = topics.find(topic => topic.dataset.guideSection === link.dataset.guideTopic);
        if (topic) {
            topic.open = true;
            topic.querySelector('summary').focus({preventScroll:true});
        }
    }));
    function openHash() {
        const topic = topics.find(topic => '#'+topic.id === location.hash);
        if (topic) { topic.open = true; topic.scrollIntoView(); }
    }
    window.addEventListener('hashchange', openHash);
    openHash();
    let printState;
    window.addEventListener('beforeprint', () => {
        printState = new Map(topics.map(topic => [topic, topic.open]));
        topics.forEach(topic => { topic.open = true; });
    });
    window.addEventListener('afterprint', () => {
        if (printState) topics.forEach(topic => { topic.open = printState.get(topic); });
    });
    guide.querySelector('[data-guide-print]').addEventListener('click', () => window.print());
})();
