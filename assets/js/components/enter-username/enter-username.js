import { validateUsername } from "./validation.js";
import { showErrors, clearErrors } from "./ui.js";
// import { joinRoom } from "../../services/rooms.js";
import { notify } from "../ui/notification.js";
import { setButtonState } from "../ui/button-state.js";

export function initEnterUsername(modal) {
    const submitBtn = modal.querySelector('#enter-username-submit');
    const usernameInput = modal.querySelector('#username');

    if (!submitBtn || !usernameInput) return;

    submitBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        clearErrors();

        console.log("submit button clicked");

        const username = usernameInput.value.trim();
        const result = validateUsername(username);

        if (!result.valid) {
            showErrors(result.errors);
            return;
        }

        setButtonState(submitBtn, 'joining');

        try {
            const payload = { username: username.trim() };

            // TODO: implement join room logic
            // await joinRoom(payload);
            await new Promise(resolve => setTimeout(resolve, 3000)); // Simulate async operation

            notify.success('Joined room successfully.');
            setButtonState(submitBtn, 'idle', { text: 'Join Room' });
        } catch (error) {
            notify.error(error.message || 'Failed to join room.');
            setButtonState(submitBtn, 'idle');
        }
    });
}