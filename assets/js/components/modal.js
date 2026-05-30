import { initCreateRoom } from './create-room/create-room.js';
import { initJoinRoom } from './join-room/join-room.js';

    // create room
    export function initCreateRoomModal() {

        const modal = document.getElementById('create-room-modal');
        if (!modal) return;

        initCreateRoom(modal);

        const privateToggle = modal.querySelector('#privateRoomToggle');
        const passwordField = modal.querySelector('#createRoomPasswordField');
        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel');
        const passwordInput = modal.querySelector('#room-password');
        const togglePasswordBtn = modal.querySelector('#toggle-password');  
        const passwordIcon = modal.querySelector('#pass-icon');

        privateToggle?.addEventListener('change', () => {
            passwordField.classList.toggle('hidden', !privateToggle.checked);
        });

        closeBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        cancelBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        togglePasswordBtn?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            passwordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
    }

    export function openCreateRoomModal() {
        document.getElementById('create-room-modal')?.classList.remove('hidden');

        const createRoomInput = document.getElementById('room-name');
        const createRoomSubmit = document.getElementById('create-room-submit'); 

        setTimeout(() => {
            createRoomInput?.focus();
            createRoomInput?.select();
        }, 100);

        createRoomInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                createRoomSubmit?.click();
            }
        });
    }

    // join room
    export function initJoinRoomModal() {
        const modal = document.getElementById('join-room-modal');
        if (!modal) return;

        initJoinRoom(modal);

        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel'); 


        closeBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        cancelBtn?.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    }
    
    export function openJoinRoomModal() {
        document.getElementById('join-room-modal')?.classList.remove('hidden');

        const input  = document.getElementById('join-room-code');
        const submitBtn = document.getElementById('join-room-submit');

        setTimeout(() => {
            input?.focus();
            input?.select();
        }, 100);

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                submitBtn?.click();
            }
        });
    }