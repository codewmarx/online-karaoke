import { initCreateRoom } from './create-room/create-room.js';
import { enforceUpperCaseMaxLength } from './utils/input-format.js';

    // create room
    export function initCreateRoomModal() {

        const modal = document.getElementById('create-room-modal');
        if (!modal) return;

        initCreateRoom(modal);

        const privateToggle = modal.querySelector('#privateRoomToggle');
        const passwordField = modal.querySelector('#passwordField');
        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel');

        privateToggle?.addEventListener('change', () => {
            passwordField.classList.toggle('hidden', !privateToggle.checked);
        });

        closeBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        cancelBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    }

    export function openCreateRoomModal() {
        document.getElementById('create-room-modal')?.classList.remove('hidden');
    }

    // join room
    export function initJoinRoomModal() {
        const modal = document.getElementById('join-room-modal');
        if (!modal) return;

        const roomCodeInput = document.getElementById('join-room-code');
        const submitBtn = modal.querySelector('#join-room-submit');
        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel'); 

        enforceUpperCaseMaxLength(roomCodeInput, 6);

        closeBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        cancelBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        submitBtn?.addEventListener('click', () => {
            const code = roomCodeInput.value.trim();
            if (!code) return alert("Room code is required" );
        });
    }
    
    export function openJoinRoomModal() {
        document.getElementById('join-room-modal')?.classList.remove('hidden');
    }