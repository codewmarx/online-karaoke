import { initCopyRoomCode } from "../enter-username/containerState.js";

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('copy-room-code');
    if (!container) return;

    initCopyRoomCode(container);
});