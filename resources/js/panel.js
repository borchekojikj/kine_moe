// Small helpers for every page of the panel.

// The menu on narrow screens.
const menuButton = document.querySelector('.menu-btn');
if (menuButton) {
    const toggle = (open) => {
        document.body.classList.toggle('menu-open', open);
        menuButton.setAttribute('aria-expanded', String(open));
        if (open) document.querySelector('.side a').focus();
    };
    menuButton.addEventListener('click', (event) => { event.stopPropagation(); toggle(true); });
    document.addEventListener('click', (event) => {
        if (document.body.classList.contains('menu-open') && !event.target.closest('.side')) toggle(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && document.body.classList.contains('menu-open')) { toggle(false); menuButton.focus(); }
    });
}

// The search field above a list hides the rows that don't match.
const search = document.getElementById('search');
const rows = [...document.querySelectorAll('.list tbody tr')];
if (search && rows.length) {
    const nothing = document.createElement('p');
    nothing.className = 'none';
    nothing.hidden = true;
    nothing.setAttribute('role', 'status');
    document.querySelector('.list').append(nothing);

    const texts = rows.map((row) => row.textContent.toLowerCase());
    search.addEventListener('input', () => {
        const words = search.value.toLowerCase().split(/\s+/).filter(Boolean);
        let shown = 0;
        rows.forEach((row, i) => {
            row.hidden = !words.every((word) => texts[i].includes(word));
            if (!row.hidden) shown += 1;
        });
        nothing.hidden = shown > 0;
        nothing.textContent = `Nothing matches “${search.value}”.`;
    });
}

// Ask before something is removed.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-sure]');
    if (link && !window.confirm(link.dataset.sure)) event.preventDefault();
});

// Dropdowns with checkboxes stay open while picking, and say what is picked.
document.querySelectorAll('.mb-3 .dropdown').forEach((dropdown) => {
    const button = dropdown.querySelector('.dropdown-toggle');
    const menu = dropdown.querySelector('.dropdown-menu');
    if (!button || !menu) return;

    button.dataset.bsAutoClose = 'outside';
    const empty = button.textContent.trim();
    const text = document.createElement('span');
    text.className = 'picked';
    button.replaceChildren(text);

    const update = () => {
        const names = [...menu.querySelectorAll('input:checked')].map((input) => input.closest('li').textContent.trim());
        text.textContent = names.length ? names.join(', ') : empty;
        button.title = names.join(', ');
    };
    menu.addEventListener('change', update);
    // Some pages fill these lists after loading.
    new MutationObserver(update).observe(menu, { childList: true });
    update();
});
