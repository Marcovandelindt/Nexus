import Chart from 'chart.js/auto';

function formatMonth(ym) {
    const [year, month] = ym.split('-');
    return new Date(parseInt(year), parseInt(month) - 1)
        .toLocaleDateString('en-US', { month: 'short', year: '2-digit' });
}

export function initGamePlaytimeChart(el) {
    const raw = JSON.parse(el.dataset.chart);

    new Chart(el, {
        type: 'bar',
        data: {
            labels: raw.labels.map(formatMonth),
            datasets: [{
                data: raw.data,
                backgroundColor: '#6366f1',
                borderWidth: 0,
                borderRadius: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: ctx => ` ${ctx.parsed.y}h` },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
                y: {
                    ticks: { color: '#94a3b8', callback: v => `${v}h` },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
            },
        },
    });
}

/**
 * PlayStation sync modal.
 *
 * Usage: <div data-component="ps-sync-modal" …>
 *   Open triggers: <button data-modal-trigger="sync-modal">
 *   Close triggers: <button data-modal-close>
 * </div>
 */

export function initSessionLengthChart(el) {
    const raw = JSON.parse(el.dataset.chart);
    const labels = ['< 15m', '15–30m', '30–60m', '1–2h', '2–3h', '3h+'];

    new Chart(el, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                data: raw,
                backgroundColor: '#6366f1',
                borderWidth: 0,
                borderRadius: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: ctx => ` ${ctx.parsed.y} sessions` },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
                y: {
                    ticks: { color: '#94a3b8', precision: 0 },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
            },
        },
    });
}

export function initHourlyChart(el) {
    const raw = JSON.parse(el.dataset.chart);
    const labels = Array.from({ length: 24 }, (_, i) => i.toString().padStart(2, '0') + ':00');

    new Chart(el, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                data: raw,
                backgroundColor: '#6366f1',
                borderWidth: 0,
                borderRadius: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: ctx => ` ${ctx.parsed.y}h` },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8', maxRotation: 0 },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
                y: {
                    ticks: { color: '#94a3b8', callback: v => `${v}h` },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
            },
        },
    });
}

export function initDowChart(el) {
    const raw = JSON.parse(el.dataset.chart);
    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    new Chart(el, {
        type: 'bar',
        data: {
            labels: days,
            datasets: [{
                data: raw,
                backgroundColor: '#6366f1',
                borderWidth: 0,
                borderRadius: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: ctx => ` ${ctx.parsed.y}h` },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
                y: {
                    ticks: { color: '#94a3b8', callback: v => `${v}h` },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    border: { color: 'rgba(255,255,255,0.1)' },
                },
            },
        },
    });
}

export function initScreensaver(el) {
    const games = JSON.parse(el.dataset.games);
    if (games.length === 0) return;

    const card       = el.querySelector('.ps-screensaver__card');
    const bgA        = el.querySelector('.ps-screensaver__bg-img--a');
    const bgB        = el.querySelector('.ps-screensaver__bg-img--b');
    const timeEl     = el.querySelector('.ps-screensaver__time');
    const dateEl     = el.querySelector('.ps-screensaver__date');
    const coverEl    = el.querySelector('.ps-screensaver__card-img');
    const platformEl = el.querySelector('.ps-screensaver__card-platform');
    const nameEl     = el.querySelector('.ps-screensaver__card-name');
    const hoursEl    = el.querySelector('.ps-screensaver__hours');
    const lastEl     = el.querySelector('.ps-screensaver__last-played');
    const prevBtn    = el.querySelector('.ps-screensaver__nav--prev');
    const nextBtn    = el.querySelector('.ps-screensaver__nav--next');
    const playBtn    = el.querySelector('.ps-screensaver__play-pause');
    const speedInput = el.querySelector('.ps-screensaver__speed');
    const speedLabel = el.querySelector('.ps-screensaver__speed-value');
    const counterEl  = el.querySelector('.ps-screensaver__counter');
    const closeBtn   = el.querySelector('.ps-screensaver__close');

    const DAYS   = ['Zondag', 'Maandag', 'Dinsdag', 'Woensdag', 'Donderdag', 'Vrijdag', 'Zaterdag'];
    const MONTHS = ['Januari', 'Februari', 'Maart', 'April', 'Mei', 'Juni', 'Juli', 'Augustus', 'September', 'Oktober', 'November', 'December'];

    let index     = 0;
    let playing   = true;
    let timerId   = null;
    let bgActive  = 'a';

    function updateClock() {
        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        timeEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        dateEl.textContent = `${DAYS[now.getDay()]} ${now.getDate()} ${MONTHS[now.getMonth()]}`;
    }

    function updateCard(game, i) {
        coverEl.src            = game.cover_url;
        coverEl.alt            = game.name;
        platformEl.textContent = game.platform;
        nameEl.textContent     = game.name;
        hoursEl.textContent    = game.hours_played;
        lastEl.textContent     = game.last_played ?? '—';
        counterEl.textContent  = `${i + 1} / ${games.length}`;
    }

    function showAt(i) {
        const game     = games[i];
        const incoming = bgActive === 'a' ? bgB : bgA;
        const outgoing = bgActive === 'a' ? bgA : bgB;

        // Crossfade background immediately
        incoming.style.backgroundImage = `url('${game.cover_url}')`;
        incoming.style.opacity = '1';
        outgoing.style.opacity = '0';
        bgActive = bgActive === 'a' ? 'b' : 'a';

        // Fade card out, swap content, fade back in
        card.classList.add('ps-screensaver__card--out');
        setTimeout(() => {
            updateCard(game, i);
            card.classList.remove('ps-screensaver__card--out');
        }, 350);
    }

    function goTo(i) {
        index = ((i % games.length) + games.length) % games.length;
        showAt(index);
    }

    function speedMs() {
        return parseInt(speedInput.value, 10) * 1000;
    }

    function startTimer() {
        clearInterval(timerId);
        timerId = setInterval(() => goTo(index + 1), speedMs());
    }

    function stopTimer() {
        clearInterval(timerId);
        timerId = null;
    }

    const ICON_PAUSE = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5" /></svg>`;
    const ICON_PLAY  = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" /></svg>`;

    function setIcon(isPlaying) {
        playBtn.innerHTML = isPlaying ? ICON_PAUSE : ICON_PLAY;
        playBtn.setAttribute('aria-label', isPlaying ? 'Pause slideshow' : 'Resume slideshow');
    }

    // Boot — no fade animation on first load
    bgA.style.backgroundImage = `url('${games[0].cover_url}')`;
    bgA.style.opacity = '1';
    updateCard(games[0], 0);
    setIcon(true);
    startTimer();
    updateClock();
    setInterval(updateClock, 1000);

    prevBtn.addEventListener('click', () => { goTo(index - 1); if (playing) startTimer(); });
    nextBtn.addEventListener('click', () => { goTo(index + 1); if (playing) startTimer(); });

    playBtn.addEventListener('click', () => {
        playing = !playing;
        setIcon(playing);
        playing ? startTimer() : stopTimer();
    });

    speedInput.addEventListener('input', () => {
        const v = parseInt(speedInput.value, 10);
        speedLabel.textContent = `${v}s`;
        if (playing) startTimer();
    });

    closeBtn.addEventListener('click', () => window.history.back());

    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft')  { goTo(index - 1); if (playing) startTimer(); }
        if (e.key === 'ArrowRight') { goTo(index + 1); if (playing) startTimer(); }
        if (e.key === ' ')          { e.preventDefault(); playBtn.click(); }
        if (e.key === 'Escape')     window.history.back();
    });
}

export function initTrophyProgressBars() {
    for (const el of document.querySelectorAll('[data-progress-rate]')) {
        el.style.width = el.dataset.progressRate + '%';
    }
}

export function initSyncModal(element) {
    const triggers = document.querySelectorAll('[data-modal-trigger="sync-modal"]');
    const closeButtons = element.querySelectorAll('[data-modal-close]');

    function openModal() {
        element.classList.add('is-open');
        element.setAttribute('aria-hidden', 'false');
        element.querySelector('input, textarea, select')?.focus();
    }

    function closeModal() {
        element.classList.remove('is-open');
        element.setAttribute('aria-hidden', 'true');
    }

    triggers.forEach(trigger => trigger.addEventListener('click', openModal));
    closeButtons.forEach(btn => btn.addEventListener('click', closeModal));

    element.addEventListener('click', (e) => {
        if (e.target === element) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && element.classList.contains('is-open')) closeModal();
    });
}
