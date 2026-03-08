
export function validateUsername(username) {
    const errors = {};

    const value = username?.trim() ?? '';

    if (!value) {
        errors.username = 'Username is required';
    } else if (value.length < 2 || value.length > 30) {
        errors.username = 'Username must be between 2 and 30 characters';
    } else if (!/^[\p{L}\p{N}._ -]+$/u.test(value)) {
        errors.username = 'Username contains invalid characters.';
    }

    return {
        valid: Object.keys(errors).length === 0, errors
    };
}