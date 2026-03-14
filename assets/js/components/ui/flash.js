/**
 * Flash messages component
 * for create room and join 
 * room success messages
 */
export const flash = {
    set(key, value) {

        // clear any existing flash messages to avoid conflicts
        Object.keys(sessionStorage)
            .filter(k => k.startsWith('flash_'))
            .forEach(k => sessionStorage.removeItem(k));

        sessionStorage.setItem(`flash_${key}`, value);
    },

    get(key) {
        const value = sessionStorage.getItem(`flash_${key}`);
        if (!value) return null;

        sessionStorage.removeItem(`flash_${key}`);
        return value;
    }
};