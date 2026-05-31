export function showErrors(errors) {
    
    if (errors.roomCode) {
        show('join-room-code', errors.roomCode);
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

export function clearJoinInputFields() {
    document.querySelectorAll(['input']).forEach(el => {
        el.textContent = '';
    });
}