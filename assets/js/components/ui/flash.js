/**
 * Flash messages component
 * for create room and join 
 * room success messages
 */
export const flash = {
    set(key, value) {
        sessionStorage.setItem(`flash_${key}`, value);
    },

    get(key) {
        const value = sessionStorage.getItem(`flash_${key}`);
        if (!value) return null;

        sessionStorage.removeItem(`flash_${key}`);
        return value;
    }
};