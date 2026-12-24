const SLIDE_INTERVAL = 5000;

export function initMoviesSlideshow() {
    const container = document.querySelector('[data-component="mv-slideshow"]');
    if (!container) return;

    const slides = container.querySelectorAll('[data-slide]');
    if (slides.length <= 1) return;

    let current = 0;
    let paused = false;

    function goTo(index) {
        slides[current].classList.remove('is-active');
        slides[current].setAttribute('aria-hidden', 'true');
        slides[current].tabIndex = -1;

        current = (index + slides.length) % slides.length;

        slides[current].classList.add('is-active');
        slides[current].setAttribute('aria-hidden', 'false');
        slides[current].tabIndex = 0;
    }

    container.addEventListener('mouseenter', () => { paused = true; });
    container.addEventListener('mouseleave', () => { paused = false; });

    setInterval(() => {
        if (!paused) goTo(current + 1);
    }, SLIDE_INTERVAL);
}

export function initMoviesCastToggle() {
    const btn = document.querySelector('[data-mv-cast-toggle]');
    if (!btn) return;

    btn.addEventListener('click', () => {
        const hidden = document.querySelectorAll('[data-mv-cast-hidden]');
        for (const card of hidden) {
            card.style.display = card.style.display === 'none' || card.style.display === '' ? 'flex' : 'none';
        }
        btn.hidden = true;
    });
}

export function initMoviesWatchModal() {
    const modal = document.getElementById('mv-watch-modal');
    if (!modal) return;

    const titleEl = modal.querySelector('#mv-watch-modal-title');
    const form = modal.querySelector('#mv-watch-modal-form');
    const select = modal.querySelector('[data-watch-precision]');
    const dateInput = modal.querySelector('[data-watch-date]');

    function updateDateInput() {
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
    }

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        dateInput.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    select.addEventListener('change', updateDateInput);

    for (const btn of document.querySelectorAll('[data-watch-movie]')) {
        btn.addEventListener('click', () => {
            if (titleEl) titleEl.textContent = btn.dataset.movieTitle ?? '';
            form.action = btn.dataset.watchUrl;
            select.value = 'date';
            dateInput.hidden = false;
            dateInput.required = true;
            dateInput.value = '';
            dateInput.type = 'date';
            openModal();
        });
    }

    for (const btn of modal.querySelectorAll('[data-modal-close]')) {
        btn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
}

export function initMoviesSearchModal() {
    const modal = document.getElementById('movies-add-modal');
    if (!modal) return;

    const searchUrl = modal.dataset.moviesSearchUrl;
    const addUrl = modal.dataset.moviesAddUrl;
    const csrf = modal.dataset.csrf;
    const input = modal.querySelector('[data-movies-search-input]');
    const results = modal.querySelector('[data-movies-search-results]');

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

        results.innerHTML = '<p class="mv-add-modal__loading">Searching…</p>';

        const url = `${searchUrl}?q=${encodeURIComponent(q)}`;
        const res = await fetch(url, { headers: { Accept: 'application/json' } });

        if (!res.ok) {
            results.innerHTML = '<p class="mv-add-modal__error">Something went wrong.</p>';
            return;
        }

        const data = await res.json();
        render(data);
    }

    function render(items) {
        if (items.length === 0) {
            results.innerHTML = '<p class="mv-add-modal__empty">No results found.</p>';
            return;
        }

        results.innerHTML = items.map(item => {
            const poster = item.poster_path
                ? `<img class="mv-tmdb-result__poster" src="https://image.tmdb.org/t/p/w92${item.poster_path}" alt="" loading="lazy">`
                : `<div class="mv-tmdb-result__poster mv-tmdb-result__poster--placeholder"></div>`;

            const year = item.year ? `<span class="mv-tmdb-result__year">${item.year}</span>` : '';
            const overview = item.overview
                ? `<p class="mv-tmdb-result__overview">${truncate(item.overview, 120)}</p>`
                : '';

            const action = item.already_added
                ? `<span class="mv-tmdb-result__added">Added</span>`
                : `<button type="button" class="btn btn--primary btn--sm" data-add-tmdb-id="${item.id}">Add</button>`;

            return `
                <div class="mv-tmdb-result">
                    ${poster}
                    <div class="mv-tmdb-result__body">
                        <span class="mv-tmdb-result__name">${escHtml(item.name)}</span>
                        ${year}
                        ${overview}
                    </div>
                    <div class="mv-tmdb-result__action">${action}</div>
                </div>`;
        }).join('');

        for (const btn of results.querySelectorAll('[data-add-tmdb-id]')) {
            btn.addEventListener('click', () => addMovie(btn, parseInt(btn.dataset.addTmdbId, 10)));
        }
    }

    async function addMovie(btn, tmdbId) {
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
