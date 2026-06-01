import { validateCreateRoom } from './validation.js';
import { showErrors, clearErrors, clearFieldsOnSubmit } from './ui.js';
import { enforceUpperCaseMaxLength } from '../utils/input-format.js';
import { createRoom } from '../../services/rooms.js';
import { notify } from '../ui/notification.js';
import { startCooldown } from '../ui/cooldown.js';
import { setButtonState } from '../ui/button-state.js';
import { persistCooldown, getRemainingCooldown, clearCooldown, COOLDOWN_KEYS } from '../cooldown/cooldown-storage.js';
import { goToRoom } from '../core/navigation.js';
import { flash } from '../ui/flash.js';

    export function initCreateRoom(modal) {

        const submitBtn = modal.querySelector('#create-room-submit');
        if (!submitBtn) return;
        
        const roomNameInput = modal.querySelector('#room-name');
        const roomCodeInput = modal.querySelector('#room-code');
        const privateToggle = modal.querySelector('#privateRoomToggle');
        const passwordInput = modal.querySelector('#room-password');
        const passwordFieldContainer = modal.querySelector('#createRoomPasswordField');
        const remaining = getRemainingCooldown(COOLDOWN_KEYS.CREATE_ROOM);
        
        // cooldown check 
        if (remaining > 0) {
            startCooldown(
                remaining,
                (seconds) => {
                    setButtonState(submitBtn, 'cooldown', { remaining: seconds });
                },
                () => {
                    clearCooldown(COOLDOWN_KEYS.CREATE_ROOM);
                    setButtonState(submitBtn, 'idle');
                }
            );
        }

        function togglePasswordField() {
            if (!passwordFieldContainer) return;
            
            if (privateToggle.checked) {
                passwordFieldContainer.classList.remove('hidden');
                passwordInput.focus();
            } else {
                passwordFieldContainer.classList.add('hidden');
                if (passwordInput) {
                    passwordInput.value = '';
                    passwordInput.classList.remove('opacity-50');
                }
            }
        }


        function buildCreateRoomPayload() {
            return {
                room_name: roomNameInput.value.trim(),
                room_code: roomCodeInput.value.trim() || null,
                is_private: privateToggle.checked,
                room_password: passwordInput.value.trim() || null,
            };
        } 

        function resetCreateRoomState() {
            roomNameInput.value = '';
            roomCodeInput.value = '';

            if (roomNameInput) roomNameInput.value = '';
            if (privateToggle) privateToggle.checked = false;

            togglePasswordField();
            clearErrors();
        }

        const closeBtns = modal.querySelectorAll('.modal-close, .modal-cancel');
        closeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                modal.classList.add('hidden');
                resetCreateRoomState();
            });
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                resetCreateRoomState();
            }
        });

        privateToggle.addEventListener('change', (e) => {
            togglePasswordField();
        });

        enforceUpperCaseMaxLength(roomCodeInput, 6);

        submitBtn.addEventListener('click', async (e) => {
            console.log("button clicked");

            e.preventDefault();
            clearErrors();

            const result = validateCreateRoom();
            if (!result.valid) {
                console.log("validation failed", result.errors);
                showErrors(result.errors);
                return;
            }
 
            console.log("validation passed, ready to submit");

            setButtonState(submitBtn, 'creating');

            const payload = buildCreateRoomPayload();

            try {
                const room = await createRoom(payload);
                flash.set('room_created', 'Room created successfully!');
                goToRoom(room.room_code);
                console.log('room created: ', room);
                setButtonState(submitBtn, 'idle');
            } catch (err) {
                console.log(err.message);
                notify.error(err.message);

                if (err.retry_after) {

                    persistCooldown(COOLDOWN_KEYS.CREATE_ROOM, err.retry_after);

                    startCooldown(
                        err.retry_after,
                        (remaining) => {
                            setButtonState(submitBtn, 'cooldown', { remaining });
                        }, 
                        () => {
                            clearCooldown(COOLDOWN_KEYS.CREATE_ROOM);
                            setButtonState(submitBtn, 'idle');
                        }
                    );
                } else {
                    setButtonState(submitBtn, 'idle');
                }
            }
        }); 

        window.addEventListener('pageshow', () => {
            if (!modal) return;
            resetCreateRoomState();
        });
    }




    