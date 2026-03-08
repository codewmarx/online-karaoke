    /**
     * Enforce uppercase and max length on an input element 
     * while keeping the cursor position intact for smooth UX 
     */
    export function enforceUpperCaseMaxLength(input, maxLength) {
        if (!input || typeof maxLength !== 'number') return;

        input.addEventListener('input', (event) => {
            const start = input.selectionStart;

            let value = input.value.toUpperCase();

            if (value.length > maxLength) {
                value = value.slice(0, maxLength);
            }

            input.value = value;
            const newPos = Math.min(start, maxLength);
            input.setSelectionRange(newPos, newPos);
        });
    }