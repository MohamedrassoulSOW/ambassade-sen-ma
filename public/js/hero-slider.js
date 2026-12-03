function bindHeroSlider() {
    const carousel = document.getElementById('accueil-slider');
    if (!carousel) {
        return;
    }

    const sync = () => {
        carousel.querySelectorAll('.carousel-item').forEach((item) => {
            const active = item.classList.contains('active');
            const video = item.querySelector('video');
            if (video) {
                if (active) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            }
            const frame = item.querySelector('iframe[data-src]');
            if (!frame) {
                return;
            }
            if (active) {
                if (frame.getAttribute('src') !== frame.dataset.src) {
                    frame.setAttribute('src', frame.dataset.src);
                }
            } else if (frame.hasAttribute('src')) {
                frame.removeAttribute('src');
            }
        });
    };

    carousel.addEventListener('slid.bs.carousel', sync);
    sync();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindHeroSlider);
} else {
    bindHeroSlider();
}
