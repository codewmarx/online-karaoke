const COOLDOWN_KEYS = {
    CREATE_ROOM: 'create_room_cooldown_expires_at',
};

export function persistCooldown(key, seconds) {
    const expiresAt = Date.now() + (seconds * 1000);
    localStorage.setItem(key, String(expiresAt));
}

export function getRemainingCooldown(key) {
    const expiresAt = localStorage.getItem(key);
    if (!expiresAt) return 0;

    const remaining = Math.ceil((Number(expiresAt) - Date.now()) / 1000);

    return remaining > 0 ? remaining : 0;
}

export function clearCooldown(key) {
    localStorage.removeItem(key);
}

export { COOLDOWN_KEYS };