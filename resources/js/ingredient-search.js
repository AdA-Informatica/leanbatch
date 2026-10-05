const form = document.getElementById('search-form');

if (form) {
    const button = document.getElementById('search-button');

    let submitting = false;

    form.addEventListener('submit', (event) => {
        if (submitting) {
            event.preventDefault();
            return;
        }

        submitting = true;
        button.disabled = true;
        button.textContent = 'Bezig...';
    });

    window.addEventListener('pageshow', () => {
        submitting = false;
        button.disabled = false;
        button.textContent = 'Zoeken';
    });
}
