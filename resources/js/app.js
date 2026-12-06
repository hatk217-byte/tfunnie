window.showFamilyComingSoon = function showFamilyComingSoon(event) {
    event?.preventDefault();
    const target = event?.currentTarget;

    let overlay = document.querySelector('.family-soon-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'family-soon-overlay';
        overlay.innerHTML = '<div class="family-soon-card" role="status">coming soon</div>';
        document.body.appendChild(overlay);
    }

    const card = overlay.querySelector('.family-soon-card');
    if (target && card) {
        const rect = target.getBoundingClientRect();
        card.style.position = 'fixed';
        card.style.left = `${rect.left + rect.width / 2}px`;
        card.style.top = `${rect.bottom + 7}px`;
    }

    window.clearTimeout(window.familySoonTimer);
    overlay.classList.add('is-visible');
    window.familySoonTimer = window.setTimeout(() => {
        overlay.classList.remove('is-visible');
    }, 1300);
};
