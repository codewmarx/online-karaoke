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
        
        const remaining = getRemainingCooldown(COOLDOWN_KEYS.CREATE_ROOM);
        /**
         * Implement cooldown check on page 
         * load to prevent spamming create 
         * room if user refreshes page after
         * hitting rate limit.
         */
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

        const roomCodeInput = modal.querySelector('#room-code');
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
                clearFieldsOnSubmit();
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
    }

    function buildCreateRoomPayload() {
        return {
            room_name: document.getElementById('room-name').value.trim(),
            room_code: document.getElementById('room-code').value.trim() || null,
            is_private: document.getElementById('privateRoomToggle').checked,
            room_password: document.getElementById('room-password').value.trim() || null,
        };
    }

    // function clearFieldsOnSubmit() {
    //     document.getElementById('room-name').value = '';
    //     document.getElementById('room-code').value = '';
    //     document.getElementById('privateRoomToggle').checked = false;
    //     document.getElementById('room-password').value = '';
    // }

    