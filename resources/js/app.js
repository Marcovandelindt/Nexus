/**
 * Nexus — application entry point.
 *
 * Import component initializers here. Each initializer receives a DOM element
 * and sets up behavior. Only runs when its [data-component] hook is present.
 *
 * Module initializers are imported from their module's resources/js/index.js:
 * import { init as initSmartHome } from '../../app/Modules/SmartHome/resources/js/index.js';
 */

import { initDisclosure } from './components/disclosure.js';
import { initBackToTop } from './components/back-to-top.js';
import { initModal } from './components/modal.js';
import { initTabs } from './components/tabs.js';
import { initSyncModal, initGamePlaytimeChart, initTrophyProgressBars, initDowChart, initHourlyChart, initSessionLengthChart, initScreensaver } from '../../app/Modules/PlayStation/resources/js/index.js';
import { initSeriesSlideshow, initSeriesCastToggle, initSeriesWatchModal, initSeriesSeasonPersistence, initSeriesSearchModal } from '../../app/Modules/Series/resources/js/index.js';
import { initMoviesSlideshow, initMoviesCastToggle, initMoviesWatchModal, initMoviesSearchModal } from '../../app/Modules/Movies/resources/js/index.js';

const initialized = new WeakSet();

function bootstrap() {
    for (const el of document.querySelectorAll('[data-component="tabs"]')) {
        if (!initialized.has(el)) {
            initTabs(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="disclosure"]')) {
        if (!initialized.has(el)) {
            initDisclosure(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-game-playtime-chart"]')) {
        if (!initialized.has(el)) {
            initGamePlaytimeChart(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-session-length-chart"]')) {
        if (!initialized.has(el)) {
            initSessionLengthChart(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-hourly-chart"]')) {
        if (!initialized.has(el)) {
            initHourlyChart(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-dow-chart"]')) {
        if (!initialized.has(el)) {
            initDowChart(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-screensaver"]')) {
        if (!initialized.has(el)) {
            initScreensaver(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="ps-sync-modal"]')) {
        if (!initialized.has(el)) {
            initSyncModal(el);
            initialized.add(el);
        }
    }

    for (const el of document.querySelectorAll('[data-component="modal"]')) {
        if (!initialized.has(el)) {
            initModal(el);
            initialized.add(el);
        }
    }
}

document.addEventListener('submit', (e) => {
    const msg = e.submitter?.dataset.confirm;
    if (msg && !window.confirm(msg)) {
        e.preventDefault();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    bootstrap();
    initBackToTop();
    initSeriesSlideshow();
    initTrophyProgressBars();
    initSeriesCastToggle();
    initSeriesWatchModal();
    initSeriesSeasonPersistence();
    initSeriesSearchModal();
    initMoviesSlideshow();
    initMoviesCastToggle();
    initMoviesWatchModal();
    initMoviesSearchModal();
});
