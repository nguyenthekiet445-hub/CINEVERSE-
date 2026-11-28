window.CineverseMotion = (() => {
    const canTilt = window.matchMedia('(hover: hover) and (pointer: fine)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function mount(root = document) {
        root.querySelectorAll('[data-tilt]').forEach((element) => {
            if (element.dataset.motionReady) return;
            element.dataset.motionReady = 'true';
            let frame = 0;

            element.addEventListener('pointermove', (event) => {
                if (!canTilt.matches || reduceMotion.matches) return;
                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    const rect = element.getBoundingClientRect();
                    const strength = Number(element.dataset.tilt) || 5;
                    const x = (event.clientX - rect.left) / rect.width - 0.5;
                    const y = (event.clientY - rect.top) / rect.height - 0.5;
                    element.style.setProperty(
                        '--rotate-x',
                        `${-y * strength}deg`,
                    );
                    element.style.setProperty(
                        '--rotate-y',
                        `${x * strength}deg`,
                    );
                    element.style.setProperty(
                        '--shine-x',
                        `${(x + 0.5) * 100}%`,
                    );
                    element.style.setProperty(
                        '--shine-y',
                        `${(y + 0.5) * 100}%`,
                    );
                    element.classList.add('is-tilting');
                });
            });

            element.addEventListener('pointerleave', () => {
                cancelAnimationFrame(frame);
                element.style.setProperty('--rotate-x', '0deg');
                element.style.setProperty('--rotate-y', '0deg');
                element.classList.remove('is-tilting');
            });
        });
    }

    return { mount };
})();

window.CineverseMotion.mount();
