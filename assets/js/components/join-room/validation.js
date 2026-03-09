export function validateJoinRoom() {
    const errors = {};

    const code = document.getElementById('join-room-code')?.value.trim() ?? '';

    if (!code) {
        errors.roomCode = 'Room code is required';
    } 
    else if (!/^[A-Z0-9]{6}$/.test(code)) {
        errors.roomCode = 'Room code must be exactly 6 alphanumeric characters.';
    }
    
    return {
        valid: Object.keys(errors).length === 0, errors
    };
}