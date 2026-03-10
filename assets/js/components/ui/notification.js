const notification = document.getElementById('app-notif');
const messageEl = document.getElementById('notif-message');
const closeBtn = document.getElementById('notif-close');
const iconEl = document.getElementById('notif-icon');
const actionEl = document.getElementById('notif-action');
const roomModal = document.getElementById('create-room-modal'); 

let hideTimeout = null;

const VARIANTS = {
    error: {
        icon: 'error',
        color: 'text-red-500',
        duration: 7000,
        allowAction: false
    },
    success: {
        icon: 'task_alt',
        color: 'text-emerald-400',
        duration: 5000,
        allowAction: false
    },
    copied: {
        icon: 'task_alt',  
        color: 'text-emerald-400',
        duration: 2500,
        allowAction: false
    },
    info: {
        icon : 'info',
        color: 'text-blue-500',
        duration: 5000,
        allowAction: false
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

function show(message, duration = VARIANTS.error.duration) {
    if (!notification || !messageEl) return;

    applyVariant('error');

    messageEl.textContent = message;
    notification.classList.remove('hidden');

    clearTimeout(hideTimeout);
    hideTimeout = setTimeout(hide, duration);
}

function success(message, options = {}) {
    if (!notification || !messageEl) return;

    const { onAction } = options;
    const variant = VARIANTS.success;

    applyVariant('success');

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

function copy(message, options = {}) {
    if (!notification || !messageEl) return;

    const { onAction } = options;
    const variant = VARIANTS.copied;

    applyVariant('copied');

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

function info(message, options = {}) {
    if (!notification || !messageEl) return;

    const { onAction } = options;
    const variant = VARIANTS.info;

    applyVariant('info');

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
    error: show,
    show,
    success,
    copy,
    hide,
    info,
};
