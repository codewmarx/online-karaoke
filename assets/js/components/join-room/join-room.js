import { validateJoinRoom } from './validation.js';
import { showErrors, clearErrors } from './ui.js';
import { enforceUpperCaseMaxLength } from '../utils/input-format.js';
import { goToRoom } from '../core/navigation.js';
import { setButtonState } from '../ui/button-state.js';
import { resetForm } from '../utils/reset-form.js';
import { flash } from '../ui/flash.js';
import { getRoomInfo } from '../../services/rooms.js';
import { notify } from '../ui/notification.js';

export function initJoinRoom(modal) {

    const input = modal.querySelector('#join-room-code');
    const submitBtn = modal.querySelector('#join-room-submit');

    if (!input || !submitBtn) return;

    enforceUpperCaseMaxLength(input, 6);

    submitBtn.addEventListener('click', async (e) => {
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

        setButtonState(submitBtn, 'joining');
        modal.classList.add('pointer-events-none');

        try {
            const room = await getRoomInfo(code);

            if (room.has_password) {

                setTimeout( () => {
                    showPasswordField(modal);
                }, 300); 

                setButtonState(submitBtn, 'idle', { text: 'Join Room' });
                modal.classList.remove('pointer-events-none');

                return;
            }
            
            flash.set('room_found', 'Room found. Enter your username to continue.');
            goToRoom(code);
            
        } catch (err) {
            console.log('API ERROR: ', err);
            notify.error(err.message || 'Room not found') ;

            setButtonState(submitBtn, 'idle', { text: 'Join Room' });
            modal.classList.remove('pointer-events-none');
        }
    });

    window.addEventListener('pageshow', () => {
        if (!modal) return;
        
        resetForm(modal);
        setButtonState(submitBtn, 'idle', { text: 'Join Room' });
        
        modal.classList.remove('pointer-events-none');
    });

}

function showPasswordField(modal) {
    const passwordContainer = modal.querySelector('#join-password-field');

    if (!passwordContainer) return;

    passwordContainer.classList.remove('hidden');
    notify.info('Password is required to join this room.');
}