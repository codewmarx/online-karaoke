import './components/core/bootstrap.js';
import { 
    initCreateRoomModal,
    openCreateRoomModal,
    initJoinRoomModal,
    openJoinRoomModal 
} from "./components/modal.js"; 

    document.addEventListener('DOMContentLoaded', () => {
        console.log('BOOTSTRAP LOADED');
        initCreateRoomModal();
        initJoinRoomModal();

        const createRoomBtn = document.getElementById('open-create-room');  
        const joinRoomBtn = document.getElementById('open-join-room');

        createRoomBtn?.addEventListener('click', () => {
            openCreateRoomModal(); 
        });
    
        joinRoomBtn?.addEventListener('click', () => {
            openJoinRoomModal(); 
        });
    });
