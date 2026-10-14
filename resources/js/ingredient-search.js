const form = document.getElementById('search-form');

if (form) {
    const button = document.getElementById('search-button');

    const BUSY_DELAY_MS = 300;

    let submitting = false;
    let busyTimer = null;

    form.addEventListener('submit', (event) => {
        if (submitting) {
            event.preventDefault();
            return;
        }

        submitting = true;

        busyTimer = setTimeout(() => {
            button.disabled = true;
            button.textContent = 'Bezig...';
        }, BUSY_DELAY_MS);
    });

    window.addEventListener('pageshow', () => {
        clearTimeout(busyTimer);
        submitting = false;
        button.disabled = false;
        button.textContent = 'Zoeken';
    });
}
