import { animate, inView } from 'motion';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const motionOffsets = {
    'fade-in': { opacity: [0, 1], filter: ['blur(6px)', 'blur(0px)'] },
    'fade-left': { opacity: [0, 1], transform: ['translateX(3rem) scale(.98)', 'translateX(0) scale(1)'] },
    'fade-right': { opacity: [0, 1], transform: ['translateX(-3rem) scale(.98)', 'translateX(0) scale(1)'] },
    'fade-up': { opacity: [0, 1], transform: ['translateY(2.25rem) scale(.985)', 'translateY(0) scale(1)'] },
    'scale-up': { opacity: [0, 1], transform: ['scale(.92)', 'scale(1)'] },
};

document.querySelectorAll('[data-motion]').forEach((element) => {
    if (prefersReducedMotion) {
        element.style.opacity = '1';

        return;
    }

    const keyframes = motionOffsets[element.dataset.motion] ?? motionOffsets['fade-up'];
    const delay = Number(element.dataset.motionDelay ?? 0) / 1000;

    element.style.opacity = '0';

    inView(element, () => {
        animate(element, keyframes, {
            delay,
            duration: 0.72,
            ease: [0.22, 1, 0.36, 1],
        });
    }, { margin: '0px 0px -70px 0px', amount: 0.12 });
});

document.querySelectorAll('[data-motion-float]').forEach((element, index) => {
    if (prefersReducedMotion) {
        return;
    }

    animate(
        element,
        {
            transform: [
                'translateY(0px) rotate(0deg)',
                `translateY(${index % 2 === 0 ? '-12px' : '10px'}) rotate(${index % 2 === 0 ? '2deg' : '-2deg'})`,
                'translateY(0px) rotate(0deg)',
            ],
        },
        {
            duration: 5 + index,
            ease: 'easeInOut',
            repeat: Infinity,
        },
    );
});

document.querySelectorAll('[data-motion-orbit]').forEach((element) => {
    if (prefersReducedMotion) {
        return;
    }

    animate(
        element,
        { transform: ['rotate(0deg)', 'rotate(360deg)'] },
        { duration: 24, ease: 'linear', repeat: Infinity },
    );
});

document.querySelectorAll('[data-motion-skeleton]').forEach((element) => {
    if (prefersReducedMotion) {
        element.style.opacity = '0.75';

        return;
    }

    const shimmer = element.firstElementChild;
    const pulseControls = animate(
        element,
        { opacity: [0.6, 1, 0.6] },
        { duration: 1.6, ease: 'easeInOut', repeat: Infinity },
    );
    const shimmerControls = shimmer
        ? animate(
            shimmer,
            { transform: ['translateX(0%) skewX(-18deg)', 'translateX(400%) skewX(-18deg)'] },
            { duration: 1.8, ease: 'easeInOut', repeat: Infinity, repeatDelay: 0.2 },
        )
        : null;

    const visibilityObserver = new MutationObserver(() => {
        if (element.style.display !== 'none') {
            return;
        }

        pulseControls.stop();
        shimmerControls?.stop();
        visibilityObserver.disconnect();
    });

    visibilityObserver.observe(element, { attributes: true, attributeFilter: ['style'] });
});

document.querySelectorAll('[data-motion-marquee]').forEach((element) => {
    const marqueeGroup = element.querySelector('[data-motion-marquee-group]');
    let controls;
    let resizeTimer;

    const startMarquee = () => {
        const distance = marqueeGroup?.getBoundingClientRect().width
            ?? element.scrollWidth / 2;

        if (distance <= 0) {
            return;
        }

        controls?.stop();
        element.style.transform = 'translateX(0px)';

        controls = animate(
            element,
            { transform: ['translateX(0px)', `translateX(-${distance}px)`] },
            {
                duration: Number(element.dataset.motionMarquee),
                ease: 'linear',
                repeat: Infinity,
            },
        );
    };

    window.requestAnimationFrame(startMarquee);

    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(startMarquee, 200);
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            controls?.pause();

            return;
        }

        controls?.play();
    });
});

document.querySelectorAll('[data-motion-ping]').forEach((element) => {
    if (prefersReducedMotion) {
        return;
    }

    animate(
        element,
        {
            opacity: [0.2, 0],
            transform: ['scale(1)', 'scale(1.8)'],
        },
        {
            duration: 3,
            ease: 'easeOut',
            repeat: Infinity,
        },
    );
});
