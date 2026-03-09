import { validateJoinRoom } from './validation.js';
import { showErrors, clearErrors } from './ui.js';
import { enforceUpperCaseMaxLength } from '../utils/input-format.js';
import { goToRoom } from '../core/navigation.js';

export function initJoinRoom(modal) {

    const input = modal.querySelector('#join-room-code');
    const submitBtn = modal.querySelector('#join-room-submit');

    if (!input || !submitBtn) return;

    enforceUpperCaseMaxLength(input, 6);

    submitBtn.addEventListener('click', (e) => {
        console.log('clicked');
        e.preventDefault();

        clearErrors();

        const result = validateJoinRoom();

        if (!result.valid) {
            console.log("Validation failed", result.errors);
            showErrors(result.errors);
            return;
        }

        const code = input.value.trim().toUpperCase();

        goToRoom(code);

    });

}