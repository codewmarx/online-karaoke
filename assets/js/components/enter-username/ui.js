
export function showErrors(errors) {
    if (errors.username) {
        show('username', errors.username);
    }
}

export function clearErrors() {
    document.querySelectorAll('[data-error]').forEach(el => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function show(field, message) {
    const el = document.querySelector(`[data-error="${field}"]`);
    if (!el) return;

    el.textContent = message;
    el.classList.remove('hidden');
}

