document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('alternativeToggle');
    const content = document.getElementById('alternativeContent');
    const chevron = document.getElementById('alternativeChevron');

    if (!toggle || !content || !chevron) {
        return;
    }

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';

        toggle.setAttribute('aria-expanded', String(!expanded));
        content.hidden = expanded;
        chevron.classList.toggle('rotate-180', !expanded);
    });
});
