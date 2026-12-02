(() => {
    const motion = window.gsap;
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

    if (reducedMotion || (!motion && typeof Element.prototype.animate !== 'function')) return;

    const curtain = document.createElement('div');
    curtain.className = 'motion-curtain';
    curtain.setAttribute('aria-hidden', 'true');
    document.body.appendChild(curtain);

    const pageContent = document.querySelector('.auth-card, .workspace-main, main');
    if (motion) {
        motion.set(curtain, { scaleY: 1, transformOrigin: 'top center' });
        motion.timeline({ defaults: { ease: 'power3.out' } })
            .to(curtain, { scaleY: 0, duration: 0.52 })
            .from(pageContent, { y: 18, autoAlpha: 0, duration: 0.46 }, '-=0.22');
    } else {
        curtain.animate([{ transform: 'scaleY(1)' }, { transform: 'scaleY(0)' }], {
            duration: 520,
            easing: 'cubic-bezier(.22, 1, .36, 1)',
            fill: 'forwards',
        });
        pageContent?.animate([{ opacity: 0, transform: 'translateY(18px)' }, { opacity: 1, transform: 'translateY(0)' }], {
            duration: 460,
            easing: 'cubic-bezier(.22, 1, .36, 1)',
        });
    }

    window.addEventListener('pageshow', (event) => {
        document.body.classList.remove('is-navigating');
        if (!event.persisted) return;

        // Back/forward cache preserves the exit animation and its hidden content.
        if (motion) {
            motion.killTweensOf([curtain, pageContent].filter(Boolean));
            motion.set(curtain, { scaleY: 0 });
            if (pageContent) motion.set(pageContent, { clearProps: 'opacity,visibility,transform' });
        } else {
            [curtain, pageContent].filter(Boolean).forEach((element) => {
                element.getAnimations().forEach((animation) => animation.cancel());
            });
        }
    });

    document.addEventListener('click', (event) => {
        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link || event.defaultPrevented || event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target || link.hasAttribute('download')) return;

        const url = new URL(link.href, window.location.href);
        const current = new URL(window.location.href);
        const sameDocument = url.pathname === current.pathname && url.search === current.search;
        if (!['http:', 'https:'].includes(url.protocol) || url.origin !== current.origin || sameDocument) return;
        if (document.body.classList.contains('is-navigating')) {
            event.preventDefault();
            return;
        }

        event.preventDefault();
        document.body.classList.add('is-navigating');
        if (motion) {
            motion.set(curtain, { scaleY: 0, transformOrigin: 'bottom center' });
            motion.timeline({ defaults: { ease: 'power3.inOut' } })
                .to(pageContent, { y: -10, autoAlpha: 0, duration: 0.18 })
                .to(curtain, {
                    scaleY: 1,
                    duration: 0.32,
                    onComplete: () => window.location.assign(url.href),
                }, '-=0.08');
            return;
        }

        pageContent?.animate([{ opacity: 1, transform: 'translateY(0)' }, { opacity: 0, transform: 'translateY(-10px)' }], {
            duration: 180,
            easing: 'ease-in',
            fill: 'forwards',
        });
        const exit = curtain.animate([{ transform: 'scaleY(0)' }, { transform: 'scaleY(1)' }], {
            duration: 320,
            easing: 'cubic-bezier(.65, 0, .35, 1)',
            fill: 'forwards',
        });
        exit.onfinish = () => window.location.assign(url.href);
    });
})();
