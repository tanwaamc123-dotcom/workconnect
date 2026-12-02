(() => {
    const root = document.querySelector('[data-home-story]');
    if (!root) return;
    const query = name => root.querySelector(`#wc-parallax-${name}`);
    const media = matchMedia('(prefers-reduced-motion: reduce)');
    const button = root.querySelector('[data-story-motion]');
    const track = root.querySelector('.wc-parallax-hero-track');
    const showcase = query('showcase');
    const scene = query('showcase-scene');
    const device = query('device');
    const floats = [...root.querySelectorAll('[data-depth]')];
    const header = document.querySelector('.site-header');
    const clamp = value => Math.max(0, Math.min(1, value));
    let reduced = media.matches, frame = 0, easedTop = null, headerHeight = 0;
    function measure() {
        headerHeight = header?.offsetHeight || 0;
        root.style.setProperty('--story-header', `${headerHeight}px`);
        easedTop = null;
    }
    function update() {
        frame = 0;
        if (reduced) return;
        const height = Math.max(1, innerHeight - headerHeight);
        const actualTop = showcase.getBoundingClientRect().top - headerHeight;
        if (easedTop === null) easedTop = actualTop;
        easedTop += (actualTop - easedTop) * .16;
        const reveal = clamp((height - easedTop) / (height * .95));
        const hold = clamp(-easedTop / Math.max(1, showcase.offsetHeight - height));
        scene.style.transform = `translateY(${(1 - reveal) * height * .62 + height * .10 - hold * 35}px) scale(${.88 + reveal * .12})`;
        scene.style.opacity = String(Math.min(1, reveal * 1.8));
        device.style.transform = `rotateX(${48 - reveal * 12 - hold * 5}deg)`;
        const lift = clamp((reveal - .55) / .45 + hold * .4);
        floats.forEach(element => {
            const depth = Number(element.dataset.depth);
            const z = Number(element.dataset.z || 0);
            const rotation = Number(element.dataset.rotate || 0);
            const mobile = innerWidth < 760;
            element.style.transform = `translate3d(0,${(1 - reveal) * 100 * depth - hold * (z < 70 ? 18 : 55) * depth}px,${lift * z * (mobile ? .42 : 1)}px) rotateX(${-5 * lift}deg) rotateY(${rotation * lift}deg) rotateZ(${rotation * lift}deg) scale(${.86 + lift * .14})`;
            element.style.opacity = String(clamp((reveal - .2) * 1.8));
        });
        device.style.setProperty('--lift', String(lift * .85));
        query('showcase-caption').style.opacity = String(clamp((reveal - .65) * 2.8));
        const travel = Math.max(1, track.offsetHeight - height);
        const progress = clamp(-(track.getBoundingClientRect().top - headerHeight) / travel);
        query('back-layer').style.transform = `translateY(${progress * -75}px) scale(${1 + progress * .06})`;
        query('front-layer').style.transform = `translateY(${progress * -160}px) scale(${1 + progress * .13})`;
        query('hero-copy').style.transform = `translateY(${progress * -90}px) scale(${1 - progress * .04})`;
        query('hero-copy').style.opacity = String(Math.max(0, 1 - progress * 1.15));
        query('hint').style.opacity = String(Math.max(0, 1 - progress * 4));
        root.querySelector('.wc-parallax-small-note').style.opacity = String(Math.max(0, .6 - progress));
        if (Math.abs(actualTop - easedTop) > .2) frame = requestAnimationFrame(update);
    }
    function schedule() { if (!frame && !reduced) frame = requestAnimationFrame(update); }
    function setMotion() {
        cancelAnimationFrame(frame); frame = 0; easedTop = null;
        root.classList.toggle('wc-parallax-reduced', reduced);
        root.classList.toggle('is-motion', !reduced);
        button.setAttribute('aria-pressed', String(reduced));
        button.textContent = reduced ? button.dataset.enable : button.dataset.reduce;
        if (reduced) {
            [scene, device, ...floats, query('back-layer'), query('front-layer'), query('hero-copy'), query('hint'), query('showcase-caption'), root.querySelector('.wc-parallax-small-note')].forEach(element => {
                element.style.removeProperty('transform');
                element.style.removeProperty('opacity');
            });
            device.style.removeProperty('--lift');
        } else update();
    }
    button.addEventListener('click', () => { reduced = !reduced; setMotion(); });
    media.addEventListener('change', event => { reduced = event.matches; setMotion(); });
    addEventListener('scroll', schedule, { passive: true });
    addEventListener('resize', () => { measure(); schedule(); });
    addEventListener('pageshow', () => { measure(); schedule(); });
    measure(); setMotion();
})();
