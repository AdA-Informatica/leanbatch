const form = document.getElementById('search-form');

if (form) {
    const button = document.getElementById('search-button');
    const label = document.getElementById('search-label');
    const spinner = document.getElementById('search-spinner');
    const status = document.getElementById('search-status');
    const section = document.getElementById('results-section');
    const results = document.getElementById('results');
    const skeleton = document.getElementById('results-skeleton');

    const BUSY_DELAY_MS = 300;

    let submitting = false;
    let busyTimer = null;

    const setBusy = (busy) => {
        button.disabled = busy;
        label.textContent = busy ? 'Bezig...' : 'Zoeken';
        spinner.classList.toggle('hidden', !busy);
        results.classList.toggle('hidden', busy);
        skeleton.classList.toggle('hidden', !busy);
        section.setAttribute('aria-busy', String(busy));
        status.textContent = busy ? 'Bezig met zoeken...' : '';
    };

    form.addEventListener('submit', (event) => {
        if (submitting) {
            event.preventDefault();
            return;
        }

        submitting = true;
        busyTimer = setTimeout(() => setBusy(true), BUSY_DELAY_MS);
    });

    window.addEventListener('pageshow', () => {
        clearTimeout(busyTimer);
        submitting = false;
        setBusy(false);
    });
}
