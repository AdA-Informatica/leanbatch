const TIMEOUT_MS = 8000;

const initImage = (wrapper) => {
    const img = wrapper.querySelector('[data-image]');
    const pulse = wrapper.querySelector('[data-image-pulse]');
    const fallback = wrapper.querySelector('[data-image-fallback]');

    if (!img) {
        return;
    }

    let settled = false;
    let timer = null;

    const settle = () => {
        settled = true;
        clearTimeout(timer);
    };

    const showImage = () => {
        if (settled) {
            return;
        }

        settle();
        img.classList.remove('opacity-0');
        pulse?.remove();
    };

    const showFallback = () => {
        if (settled) {
            return;
        }

        settle();
        pulse?.remove();
        img.remove();
        fallback.classList.remove('hidden');
        fallback.classList.add('flex');
    };

    img.addEventListener('load', showImage);
    img.addEventListener('error', showFallback);

    // afbeelding was al klaar of mislukt voordat dit script draaide
    if (img.complete) {
        img.naturalWidth > 0 ? showImage() : showFallback();
        return;
    }

    // time-out pas starten als de kaart zichtbaar is
    const observer = new IntersectionObserver((entries) => {
        if (!entries[0].isIntersecting) {
            return;
        }

        observer.disconnect();

        if (!settled) {
            timer = setTimeout(showFallback, TIMEOUT_MS);
        }
    });

    observer.observe(wrapper);
};

document.querySelectorAll('[data-image-wrapper]').forEach(initImage);
