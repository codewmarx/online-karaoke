    export function validateCreateRoom() {
        const errors = {};

        const roomName = document.getElementById('room-name')?.value.trim() ?? '';
        const roomCode = document.getElementById('room-code')?.value.trim() ?? '';
        const isPrivate = document.getElementById('privateRoomToggle')?.checked ?? false;
        const password = document.getElementById('room-password')?.value.trim() ?? '';

        if (!roomName) {
            errors.roomName = 'Room name is required';
        } else if (roomName.length < 4 || roomName.length > 50) {
            errors.roomName = 'Room name must be between 4 and 50 characters';
        }

        if (roomCode) {
            const code = roomCode.toUpperCase();
            if (!/^[A-Z0-9]{6}$/.test(code)) {
                errors.roomCode = 'Room code must be exactly 6 letters or numbers';
            }
        }

        if (isPrivate) {
            if (!password) {
                errors.password = 'Password is required for private rooms';
            } else if (password.length < 4 || password.length > 32) {
                errors.password = 'Password must be 4-32 characters';
            }
        }

        return {
            valid: Object.keys(errors).length === 0, errors
        };
    }