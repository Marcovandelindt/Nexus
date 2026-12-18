/**
 * Tabs component — switches between named panels.
 *
 * Usage:
 *   <div data-component="tabs">
 *     <div role="tablist">
 *       <button role="tab" aria-selected="true"  aria-controls="panel-a" id="tab-a">A</button>
 *       <button role="tab" aria-selected="false" aria-controls="panel-b" id="tab-b">B</button>
 *     </div>
 *     <div id="panel-a" role="tabpanel" aria-labelledby="tab-a">…</div>
 *     <div id="panel-b" role="tabpanel" aria-labelledby="tab-b" hidden>…</div>
 *   </div>
 *
 * Active tab is persisted in the URL hash and restored on page load.
 */

export function initTabs(element) {
    const tabs = [...element.querySelectorAll('[role="tab"]')];

    function activate(tab) {
        tabs.forEach(t => {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            const panel = document.getElementById(t.getAttribute('aria-controls'));
            if (panel) panel.hidden = !active;
        });
    }

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            activate(tab);
            history.replaceState(null, '', '#' + tab.getAttribute('aria-controls'));
        });

        tab.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') tabs[(i + 1) % tabs.length].focus();
            if (e.key === 'ArrowLeft') tabs[(i - 1 + tabs.length) % tabs.length].focus();
        });
    });

    const hash = window.location.hash.slice(1);
    const targetTab = hash ? tabs.find(t => t.getAttribute('aria-controls') === hash) : null;
    if (targetTab) activate(targetTab);
}
