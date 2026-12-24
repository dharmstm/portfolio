document.addEventListener('DOMContentLoaded', () => {
    const cards = [...document.querySelectorAll('.research-card')];
    const search = document.getElementById('researchSearch');
    const app = document.getElementById('applicationFilter');
    const type = document.getElementById('typeFilter');
    const severity = document.getElementById('severityFilter');
    const sort = document.getElementById('dateSort');
    const clear = document.getElementById('clearFilters');
    const count = document.getElementById('researchCount');
    const noResults = document.getElementById('noResults');
    const grid = document.getElementById('researchGrid');
    if (!cards.length || !grid) return;

    const applyFilters = () => {
        const query = (search?.value || '').trim().toLowerCase();
        let visible = cards.filter(card => {
            const haystack = card.textContent.toLowerCase();
            const appMatch = !app?.value || card.dataset.application === app.value;
            const typeMatch = !type?.value || card.dataset.type === type.value;
            const severityMatch = !severity?.value || card.dataset.severity === severity.value;
            return haystack.includes(query) && appMatch && typeMatch && severityMatch;
        });

        if (sort?.value === 'oldest') visible.sort((a, b) => a.dataset.date.localeCompare(b.dataset.date));
        if (sort?.value === 'newest') visible.sort((a, b) => b.dataset.date.localeCompare(a.dataset.date));

        cards.forEach(card => card.style.display = 'none');
        visible.forEach(card => grid.appendChild(card));
        visible.forEach(card => card.style.display = 'flex');
        if (count) count.textContent = `${visible.length} research item${visible.length === 1 ? '' : 's'}`;
        if (noResults) noResults.style.display = visible.length ? 'none' : 'block';
    };

    [search, app, type, severity, sort].forEach(control => control?.addEventListener(control === search ? 'input' : 'change', applyFilters));
    clear?.addEventListener('click', () => {
        [search, app, type, severity, sort].forEach(control => { if (control) control.value = ''; });
        applyFilters();
    });

    // Explicit index files also work when the portfolio is opened directly with file://.
    document.querySelectorAll('a[href$="/"]').forEach(link => {
        const href = link.getAttribute('href');
        if (href && !href.startsWith('http')) link.setAttribute('href', `${href}index.html`);
    });

    applyFilters();
});
