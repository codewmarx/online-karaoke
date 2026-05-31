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
    const passwordInput = modal.querySelector('#join-room-password');
    const passwordHint = modal.querySelector('#password-hint');
    const passFieldContainer = modal.querySelector('#joinRoomPasswordField');

    if (!input || !submitBtn) return;

    let requiresPassword = false;

    function hidePasswordField() {
        if (!passFieldContainer) return;

        passFieldContainer.classList.remove('opacity-100', 'max-h-40');
        passFieldContainer.classList.add('opacity-0', 'max-h-0');

        if (passwordInput) {
            passwordInput.value = '';
            passwordInput.classList.remove('border-red-500');
        }

        if (passwordHint) {
            passwordHint.textContent = '';
            passwordHint.classList.add('hidden');
        }
    }

    function resetPasswordState() {
        if (!requiresPassword) return;

        clearErrors();
        requiresPassword = false;
        hidePasswordField();

        if (submitBtn) {
            setButtonState(submitBtn, 'idle', { text: 'Join Room' });
        }

        input.value = '';
    }

    function showPasswordField() {
        if (!passFieldContainer) return;

        passFieldContainer.classList.remove('opacity-0', 'max-h-0');
        passFieldContainer.classList.add('opacity-100', 'max-h-40');
        
        if (passwordInput) { passwordInput.focus(); }
    }

    const closeButtons = modal.querySelectorAll('.modal-close, .modal-cancel');
    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            resetPasswordState();
            modal.classList.add('hidden');
        });
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            resetJoinState();
            modal.classList.add('hidden');
        }
    });

    enforceUpperCaseMaxLength(input, 6);

    input.addEventListener('input', () => {
        if (requiresPassword) {
            resetPasswordState();
        }
    });

    if (passwordInput) {
        passwordInput.addEventListener('input', () => {
            passwordInput.classList.remove('border-red-500');

            if (passwordHint  && passwordHint.textContent === 'Password is required.') {
                passwordHint.classList.add('hidden');
            }
        });
    }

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
