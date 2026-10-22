document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('meal-modal');
    const modalDay = document.getElementById('meal-modal-day');
    const closeBtn = document.getElementById('meal-modal-close');
    const addButtons = document.querySelectorAll('[data-add-meal]');
    const pickButtons = document.querySelectorAll('[data-pick-recipe]');

    if (!modal) {
        return;
    }

    let selectedDayKey = null;

    function openModal(dayKey, dayLabel) {
        selectedDayKey = dayKey;
        modalDay.textContent = dayLabel;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        selectedDayKey = null;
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

    pickButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (selectedDayKey === null) {
                return;
            }

            const zone = document.querySelector(
                `[data-day-meals][data-day-key="${selectedDayKey}"]`
            );

            if (!zone) {
                return;
            }

            zone.querySelector('[data-empty]')?.remove();

            const card = document.createElement('div');
            card.className = 'rounded-xl border border-gray-100 bg-gray-50 px-3 py-2.5';
            card.innerHTML = `
                <p class="truncate text-sm font-medium text-gray-900"></p>
                <p class="mt-0.5 text-xs text-gray-500">1 portie</p>
            `;
            card.querySelector('p').textContent = btn.dataset.recipeTitle;
            zone.appendChild(card);

            closeModal();
        });
    });
});
