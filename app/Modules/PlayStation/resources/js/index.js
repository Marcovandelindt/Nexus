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
