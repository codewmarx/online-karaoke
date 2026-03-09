export function resetForm(modal) {
    const inputs = document.querySelectorAll('input');

    inputs.forEach(input => {
        input.value = '';
    });
}