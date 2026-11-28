/* Presentation only. PHP renders pages and handles all forms and durable data. */
'use strict';

const menuButton = document.querySelector('[data-menu-toggle]');
menuButton?.addEventListener('click', () => {
    const header = document.querySelector('.site-header');
    const open = header.classList.toggle('menu-open');
    menuButton.setAttribute('aria-expanded', String(open));
});

const slides = [...document.querySelectorAll('.php-hero-slide')];
let slideIndex = 0;
let playing = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let timer;

function showSlide(direction) {
    if (!slides.length) return;
    slides[slideIndex].hidden = true;
    slideIndex = (slideIndex + direction + slides.length) % slides.length;
    slides[slideIndex].hidden = false;
    const counter = document.querySelector('.slider-counter');
    if (counter)
        counter.textContent =
            String(slideIndex + 1).padStart(2, '0') +
            ' / ' +
            String(slides.length).padStart(2, '0');
}

function scheduleSlider() {
    clearInterval(timer);
    if (playing && slides.length > 1)
        timer = setInterval(() => showSlide(1), 7000);
}

document.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
    showSlide(-1);
    scheduleSlider();
});
document.querySelector('[data-hero-next]')?.addEventListener('click', () => {
    showSlide(1);
    scheduleSlider();
});
document
    .querySelector('[data-hero-pause]')
    ?.addEventListener('click', (event) => {
        playing = !playing;
        event.currentTarget.textContent = playing ? 'Ⅱ' : '▷';
        event.currentTarget.setAttribute(
            'aria-label',
            playing ? 'Tạm dừng' : 'Phát slider',
        );
        scheduleSlider();
    });
document.addEventListener('visibilitychange', () => {
    if (document.hidden) clearInterval(timer);
    else scheduleSlider();
});
scheduleSlider();

for (const button of document.querySelectorAll('[data-faq-toggle]')) {
    button.addEventListener('click', () => {
        const open = button.closest('.faq-item').classList.toggle('open');
        button.setAttribute('aria-expanded', String(open));
    });
}

for (const button of document.querySelectorAll('[data-rail-direction]')) {
    button.addEventListener('click', () => {
        const rail = document.querySelector('#home-film-rail');
        rail?.scrollBy({
            left: Number(button.dataset.railDirection) * rail.clientWidth * 0.8,
            behavior: 'smooth',
        });
    });
}

for (const button of document.querySelectorAll('[data-copy-code]')) {
    button.addEventListener('click', async () => {
        const code = button.dataset.copyCode;
        try {
            await navigator.clipboard.writeText(code);
            button.textContent = 'Đã sao chép ' + code;
        } catch {
            button.textContent = 'Mã ưu đãi: ' + code;
        }
    });
}

document
    .querySelector('[data-print]')
    ?.addEventListener('click', () => window.print());
