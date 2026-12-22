export function initSeriesCastToggle() {
    const btn = document.querySelector('[data-cast-toggle]');
    if (!btn) return;

    btn.addEventListener('click', () => {
        const hidden = document.querySelectorAll('[data-cast-hidden]');
        for (const card of hidden) {
            card.style.display = card.style.display === 'none' || card.style.display === '' ? 'flex' : 'none';
        }
        btn.hidden = true;
    });
}

export function initSeriesWatchToggles() {
    for (const btn of document.querySelectorAll('[data-watch-toggle]')) {
        btn.addEventListener('click', () => {
            const form = document.getElementById(btn.dataset.target);
            if (!form) return;
            form.hidden = !form.hidden;
            btn.setAttribute('aria-expanded', String(!form.hidden));
        });
    }
}

export function initSeriesWatchPrecision() {
    for (const select of document.querySelectorAll('[data-watch-precision]')) {
        const form = select.closest('.se-watch-form__fields');
        const dateInput = form?.querySelector('[data-watch-date]');
        if (!dateInput) continue;

        const update = () => {
            dateInput.hidden = select.value === 'ever';
            dateInput.required = select.value !== 'ever';

            if (select.value === 'month') {
                dateInput.type = 'month';
            } else if (select.value === 'year') {
                dateInput.type = 'number';
                dateInput.min = '1900';
                dateInput.max = new Date().getFullYear().toString();
                dateInput.placeholder = 'YYYY';
            } else {
                dateInput.type = 'date';
            }
        };

        select.addEventListener('change', update);
    }
}

export function initSeriesSearchModal() {
    const modal = document.getElementById('series-add-modal');
    if (!modal) return;

    const searchUrl = modal.dataset.seriesSearchUrl;
    const addUrl = modal.dataset.seriesAddUrl;
    const csrf = modal.dataset.csrf;
    const input = modal.querySelector('[data-series-search-input]');
    const results = modal.querySelector('[data-series-search-results]');

    let debounceTimer = null;
    let currentQuery = '';

    input.addEventListener('input', () => {
        const q = input.value.trim();
        clearTimeout(debounceTimer);

        if (q === '') {
            results.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => search(q), 350);
    });

    async function search(q) {
        if (q === currentQuery) return;
        currentQuery = q;

        results.innerHTML = '<p class="se-add-modal__loading">Searching…</p>';

        const url = `${searchUrl}?q=${encodeURIComponent(q)}`;
        const res = await fetch(url, { headers: { Accept: 'application/json' } });

        if (!res.ok) {
            results.innerHTML = '<p class="se-add-modal__error">Something went wrong.</p>';
            return;
        }

        const data = await res.json();
        render(data);
    }

    function render(items) {
        if (items.length === 0) {
            results.innerHTML = '<p class="se-add-modal__empty">No results found.</p>';
            return;
        }

        results.innerHTML = items.map(item => {
            const poster = item.poster_path
                ? `<img class="se-tmdb-result__poster" src="https://image.tmdb.org/t/p/w92${item.poster_path}" alt="" loading="lazy">`
                : `<div class="se-tmdb-result__poster se-tmdb-result__poster--placeholder"></div>`;

            const year = item.year ? `<span class="se-tmdb-result__year">${item.year}</span>` : '';
            const overview = item.overview
                ? `<p class="se-tmdb-result__overview">${truncate(item.overview, 120)}</p>`
                : '';

            const action = item.already_added
                ? `<span class="se-tmdb-result__added">Added</span>`
                : `<button type="button" class="btn btn--primary btn--sm" data-add-tmdb-id="${item.id}">Add</button>`;

            return `
                <div class="se-tmdb-result">
                    ${poster}
                    <div class="se-tmdb-result__body">
                        <span class="se-tmdb-result__name">${escHtml(item.name)}</span>
                        ${year}
                        ${overview}
                    </div>
                    <div class="se-tmdb-result__action">${action}</div>
                </div>`;
        }).join('');

        for (const btn of results.querySelectorAll('[data-add-tmdb-id]')) {
            btn.addEventListener('click', () => addShow(btn, parseInt(btn.dataset.addTmdbId, 10)));
        }
    }

    async function addShow(btn, tmdbId) {
        btn.disabled = true;
        btn.textContent = 'Adding…';

        const res = await fetch(addUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ tmdb_id: tmdbId }),
        });

        if (res.redirected) {
            window.location.href = res.url;
            return;
        }

        if (!res.ok) {
            btn.disabled = false;
            btn.textContent = 'Add';
            return;
        }

        // Redirect to show page from JSON response or fallback to index
        const data = await res.json().catch(() => null);
        window.location.href = data?.redirect ?? addUrl;
    }

    function truncate(str, max) {
        return str.length > max ? str.slice(0, max).trimEnd() + '…' : str;
    }

    function escHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
}
