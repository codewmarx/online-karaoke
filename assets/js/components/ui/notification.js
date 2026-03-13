const notification = document.getElementById('app-notif');
const messageEl = document.getElementById('notif-message');
const closeBtn = document.getElementById('notif-close');
const iconEl = document.getElementById('notif-icon');
const actionEl = document.getElementById('notif-action');

let hideTimeout = null;

const VARIANTS = {
    error: {
        icon: 'error',
        color: 'text-red-500',
        duration: 5000,
    },
    success: {
        icon: 'task_alt',
        color: 'text-emerald-400',
        duration: 5000,
    },
    copied: {
        icon: 'task_alt',  
        color: 'text-emerald-400',
        duration: 2500,
    },
    info: {
        icon : 'info',
        color: 'text-blue-500',
        duration: 5000,
    },
};

function applyVariant(type) {
    if (!iconEl) return;

    const variant = VARIANTS[type] || VARIANTS.error;

    iconEl.className = `mt-1 ${variant.color}`;
    iconEl.innerHTML = `<span class="material-symbols-outlined text-[22px]"> ${variant.icon} </span>`;

    if (actionEl) {
        actionEl.classList.add('hidden');
        actionEl.onclick = null;
    }
}

function showVariant(type, message, options = {}) {
    if (!notification || !messageEl) return;

    const variant = VARIANTS[type] || VARIANTS.error;
    const { onAction } = options;

    applyVariant(type);

    messageEl.textContent = message;
    notification.classList.remove('hidden');

    if (actionEl && typeof onAction === 'function') {
        actionEl.classList.remove('hidden');
        actionEl.onclick = () => {
            hide();
            onAction();
        };
    }

    clearTimeout(hideTimeout);
    hideTimeout = setTimeout(hide, variant.duration);
}

function hide() {
    if (!notification) return;
    notification.classList.add('hidden');
}

if (closeBtn) {
    closeBtn.addEventListener('click', hide);
}

export const notify = {
    error: (message, options) => showVariant('error', message, options),
    success: (message, options) => showVariant('success', message, options),
    copied: (message, options) => showVariant('copied', message, options),
    info: (message, options) => showVariant('info', message, options),
    hide
};
