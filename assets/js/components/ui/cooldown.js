
let activeTimer = null;

export function startCooldown(seconds, onTick, onComplete) {
    if (activeTimer) {
        clearInterval(activeTimer);
        activeTimer = null;
    }

    let remaining = seconds;

    if (typeof onTick === 'function') onTick(remaining);

    activeTimer = setInterval(() => {
        remaining--;

        if (remaining <= 0) {
            clearInterval(activeTimer);
            activeTimer = null;
            if (typeof onComplete === 'function') onComplete();
            return;
        }

        if (typeof onTick === 'function') onTick(remaining);
    }, 1000);
}