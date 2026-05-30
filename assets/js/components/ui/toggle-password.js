export function initPasswordToggle(inputId, toggleBtnId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const togglePasswordBtn = document.getElementById(toggleBtnId);
    const passwordIcon = document.getElementById(iconId);

    if (!passwordInput || !togglePasswordBtn || !passwordIcon) return;

    togglePasswordBtn.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        passwordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
    });
}