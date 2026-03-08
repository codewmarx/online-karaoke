
export function setButtonState(button, state, extra = {}) {
    const textEl = button.querySelector('.btn-text');
    const spinner = button.querySelector('.btn-spinner');

    if (!textEl || !spinner) return;

    switch (state) {
        case 'idle':
            button.disabled = false;
            textEl.textContent = extra.text || 'Create Room';
            spinner.classList.add('hidden');
            break;

        case 'creating':
            button.disabled = true;
            textEl.textContent = extra.text || 'Creating';
            spinner.classList.remove('hidden');
            break;

        case 'cooldown':
            button.disabled = true;
            textEl.textContent = extra.text || `Please wait ${extra.remaining}s`;
            spinner.classList.add('hidden');
            break;

        case 'joining':
            button.disabled = true;
            textEl.textContent = extra.text || 'Joining';
            spinner.classList.remove('hidden');
            break;

        default: 
            console.warn(`Unknow button state: ${state}`);
            break;
    }
}
