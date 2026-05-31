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

    let requiresPassword = false;

    function resetPasswordState() {
        if (!requiresPassword) return;

        clearErrors();
        requiresPassword = false;
        hidePasswordField(modal);
        if (submitBtn) {
            setButtonState(submitBtn, 'idle', { text: 'Join Room' });
        }

         if (passwordInput) { passwordInput.classList.remove('border-red-500'); }
         if (passwordHint) { passwordHint.classList.add('hidden'); }
    }

    const input = modal.querySelector('#join-room-code');
    const submitBtn = modal.querySelector('#join-room-submit');
    
    const passwordInput = modal.querySelector('#join-room-password');
    const passwordHint = modal.querySelector('#password-hint');

    if (passwordInput) {
        passwordInput.addEventListener('input', () => {
            passwordInput.classList.remove('border-red-500');

            if (passwordHint  && passwordHint.textContent === 'Password is required.') {
                passwordHint.classList.add('hidden');
            }
        });
    }

    if (!input || !submitBtn) return;

    enforceUpperCaseMaxLength(input, 6);

    input.addEventListener('input', () => {
        resetPasswordState();
    });

    submitBtn.addEventListener('click', async (e) => {
        console.log('clicked');
        e.preventDefault();
        if (submitBtn.disabled) return;
        clearErrors();
        
        const code = input.value.trim().toUpperCase();

        if (requiresPassword) {
            const password = passwordInput?.value.trim();

            if (!password) {
                notify.error('Password is required.');          
                passwordInput.classList.add('border-red-500');          

                if (passwordHint) {
                    passwordHint.textContent = 'Password is required.';
                    passwordHint.classList.remove('hidden');
                    passwordHint.classList.add('text-red-500');
                }           

                return;
            } else {
                
            }

            // temporary flash message until we implement password validation
            notify.success('Joining room...');
            return;
        }

        const result = validateJoinRoom();
        if (!result.valid) {
            console.log("Validation failed", result.errors);
            showErrors(result.errors);
            return;
        }

        setButtonState(submitBtn, 'joining');
        modal.classList.add('pointer-events-none');

        try {
            const room = await getRoomInfo(code);

            if (room.has_password) {
                requiresPassword = true;
                showPasswordField(modal);
                
                setButtonState(submitBtn, 'idle', { text: 'Enter Password' });
                notify.info('This room is password protected');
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
    const el = modal.querySelector('#joinRoomPasswordField');
    if (!el) return;

    el.classList.remove('opacity-0', 'max-h-0');
    el.classList.add('opacity-100', 'max-h-40');
 
    const input = el.querySelector('input');
    if (input) input.focus();
}

function hidePasswordField(modal) {
    const el = modal.querySelector('#joinRoomPasswordField');
    if (!el) return;

     el.classList.remove('opacity-100', 'max-h-40');
     el.classList.add('opacity-0', 'max-h-0');

     const passInput = modal.querySelector('#join-room-password');
     if (passInput) {
        passInput.value = '';
        passInput.classList.remove('border-red-500');
     }

     const passHint = modal.querySelector('#password-hint');
     if (passHint) {
        passHint.textContent = '';
        passHint.classList.add('hidden');
     }
}