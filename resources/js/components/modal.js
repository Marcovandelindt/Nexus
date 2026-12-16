/**
 * Generic modal component.
 *
 * Usage:
 *   <div data-component="modal" id="my-modal" role="dialog" aria-modal="true" aria-hidden="true">
 *     <div class="modal">
 *       <button data-modal-close>…</button>
 *     </div>
 *   </div>
 *   <button data-modal-trigger="my-modal">Open</button>
 *
 * The trigger's value must match the modal element's id.
 */

export function initModal(element) {
    const triggers = document.querySelectorAll(`[data-modal-trigger="${element.id}"]`);
    const closeButtons = element.querySelectorAll('[data-modal-close]');

    function open() {
        element.classList.add('is-open');
        element.setAttribute('aria-hidden', 'false');
        element.querySelector('input, textarea, select')?.focus();
    }

    function close() {
        element.classList.remove('is-open');
        element.setAttribute('aria-hidden', 'true');
    }

    triggers.forEach(t => t.addEventListener('click', open));
    closeButtons.forEach(b => b.addEventListener('click', close));

    element.addEventListener('click', e => {
        if (e.target === element) close();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && element.classList.contains('is-open')) close();
    });
}
