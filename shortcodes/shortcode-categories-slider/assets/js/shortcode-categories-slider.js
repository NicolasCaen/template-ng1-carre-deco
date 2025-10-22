document.addEventListener('DOMContentLoaded', () => {
    // on traite chaque slider indépendamment
    document.querySelectorAll('.js-cat-slider').forEach((slider, idx) => {
        const slides     = [...slider.querySelectorAll('.js-cat-slide')];
        const btnPrevAll = [...slider.parentElement.querySelectorAll('.js-cat-prev')];
        const btnNextAll = [...slider.parentElement.querySelectorAll('.js-cat-next')];

        if (!slides.length) return;

        let current = 0;
        const id    = `cat-slider-${idx}`;
        slider.setAttribute('data-slider-id', id);

        const activate = index => {
            slides.forEach(s => s.classList.remove('is-active'));
            slides[index]?.classList.add('is-active');
        };

        const next = () => {
            current = (current + 1) % slides.length;
            activate(current);
        };
        const prev = () => {
            current = (current - 1 + slides.length) % slides.length;
            activate(current);
        };

        // on attache le même comportement à TOUTES les flèches prev / next
        btnPrevAll.forEach(btn => btn.addEventListener('click', prev));
        btnNextAll.forEach(btn => btn.addEventListener('click', next));

        activate(0); // première slide visible
    });
});