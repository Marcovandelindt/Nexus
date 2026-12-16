/**
 * PlayStation sync modal.
 *
 * Usage: <div data-component="ps-sync-modal" …>
 *   Open triggers: <button data-modal-trigger="sync-modal">
 *   Close triggers: <button data-modal-close>
 * </div>
 */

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
