import { initEnterUsername } from '../../components/enter-username/enter-username.js';
import { initCopyRoomCode } from '../enter-username/containerState.js';
import { openJoinRoomModal } from '../modal.js';
import { flash } from '../ui/flash.js';
import { notify } from '../ui/notification.js';

document.addEventListener('DOMContentLoaded', () => {
    console.log('BOOTSTRAP RUNNING');
    console.log('SERVER FLASH: ', window.SERVER_FLASH);
    console.log('SESSION STORAGE:', {...sessionStorage});

    const serverFlash = window.SERVER_FLASH || {};

    if (serverFlash.room_not_found) {
        notify.error(serverFlash.room_not_found);

        openJoinRoomModal();
    }

    const roomCode = getRoomCodeFromURL();
    if (!roomCode) {
        console.error('No room code found in URL');
        return;
    }

    const modal = document.querySelector('#enter-username-modal');
    if (modal) {
        initEnterUsername(modal);
    }

    const copyContainer = document.getElementById('copy-room-code');
    if (copyContainer) {
        initCopyRoomCode(copyContainer);
    }

    const createdMessage = flash.get('room_created');
    if (createdMessage) {
        notify.success(createdMessage);
    }

    const roomFoundMessage = flash.get('room_found');
    if (roomFoundMessage) {
        notify.info(roomFoundMessage);
    }

    const errorMessage = flash.get('room_not_found');
    if (errorMessage) {
        notify.error(errorMessage);
    }
}); 

function getRoomCodeFromURL() {
    return window.ROOM_CODE ?? null;
}