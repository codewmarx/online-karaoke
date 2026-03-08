    export function showErrors(errors) {
        if (errors.roomName) {
            show('room-name', errors.roomName);
        }

        if (errors.roomCode) {
            show('room-code', errors.roomCode);
        }

        if (errors.password) {
            show('room-password', errors.password);
        }
    }

    export function clearErrors() {
        document.querySelectorAll('[data-error]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    }

    function show(field, message) {
        const el = document.querySelector(`[data-error="${field}"]`);
        if (!el) return;
        
        el.textContent = message;
        el.classList.remove('hidden');
    }

    export function clearFieldsOnSubmit() {
        document.querySelectorAll('[input]').forEach(el => {
            el.textContent = '';
        });
    }