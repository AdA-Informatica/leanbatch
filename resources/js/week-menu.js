document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('meal-modal');
    const modalDay = document.getElementById('meal-modal-day');
    const closeBtn = document.getElementById('meal-modal-close');
    const addButtons = document.querySelectorAll('[data-add-meal]');
    const dayKeyInputs = document.querySelectorAll('[data-meal-day-key]');

    if (!modal) {
        return;
    }

    function openModal(dayKey, dayLabel) {
        dayKeyInputs.forEach((input) => {
            input.value = dayKey;
        });
        if (modalDay) {
            modalDay.textContent = dayLabel;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    addButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            openModal(btn.dataset.dayKey, btn.dataset.dayLabel);
        });
    });

    closeBtn?.addEventListener('click', closeModal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });
});
