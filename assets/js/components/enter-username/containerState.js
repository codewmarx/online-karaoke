import { notify } from '../ui/notification.js';

export function initCopyRoomCode(container) {
    const codeEl = container.querySelector('#room-code-display');
    const iconEl = container.querySelector('.material-symbols-outlined');

    if (!codeEl || !iconEl) return;

    let resetTimeout;

    container.addEventListener('click', async () => {
        await navigator.clipboard.writeText(codeEl.textContent.trim());

        iconEl.textContent = 'check';
        iconEl.classList.add('text-emerald-400');
        iconEl.classList.remove('group-hover:text-white');

        notify.copied('Room code copied successfully!');

        clearTimeout(resetTimeout);
        resetTimeout = setTimeout(() => {
            iconEl.textContent = 'content_copy';
            iconEl.classList.remove('text-emerald-400');
            iconEl.classList.add('group-hover:text-white');
        }, 1200);
    });
}