export function goToRoom(roomCode) {
    const baseUrl = window.BASE_URL || '';
    navigateWithUI(() => {
        window.location.href = `${baseUrl}/room/${encodeURIComponent(roomCode)}`;
    });
}

export function goToHome() {
    const baseUrl = window.BASE_URL || '';
    window.location.href = `${baseUrl}/`;
}

export function navigateWithUI(callback) {
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            callback();
        });
    });
}