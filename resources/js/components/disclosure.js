/**
 * Disclosure component — toggles visibility of a content panel.
 *
 * Usage:
 *   <div data-component="disclosure">
 *     <button type="button" data-disclosure-trigger aria-expanded="false">Label</button>
 *     <div data-disclosure-content hidden>…</div>
 *   </div>
 */

export function initDisclosure(element) {
    const trigger = element.querySelector('[data-disclosure-trigger]');
    const content = element.querySelector('[data-disclosure-content]');

    if (!trigger || !content) return;

    trigger.addEventListener('click', () => {
        const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
        content.hidden = isExpanded;
        trigger.setAttribute('aria-expanded', String(!isExpanded));
    });
}
