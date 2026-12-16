/**
 * Disclosure component — toggles visibility of a content panel with animation.
 *
 * Usage:
 *   <div data-component="disclosure">
 *     <button type="button" data-disclosure-trigger aria-expanded="true">Label</button>
 *     <div data-disclosure-content>…</div>
 *   </div>
 *
 * The component wraps inner content in a div so grid-row animation can clip it.
 * Start open:  aria-expanded="true"  (no extra class needed)
 * Start closed: aria-expanded="false" (adds is-collapsed on init)
 */

export function initDisclosure(element) {
    const trigger = element.querySelector('[data-disclosure-trigger]');
    const content = element.querySelector('[data-disclosure-content]');

    if (!trigger || !content) return;

    // Wrap all children in a single div so overflow:hidden clips during animation.
    const inner = document.createElement('div');
    while (content.firstChild) inner.appendChild(content.firstChild);
    content.appendChild(inner);

    if (trigger.getAttribute('aria-expanded') === 'false') {
        content.classList.add('is-collapsed');
    }

    trigger.addEventListener('click', () => {
        const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
        trigger.setAttribute('aria-expanded', String(!isExpanded));
        content.classList.toggle('is-collapsed', isExpanded);
    });
}
