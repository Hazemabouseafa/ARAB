const search = document.querySelector('#search');
if (search) {
  const cards = [...document.querySelectorAll('.product')];
  const filters = [...document.querySelectorAll('[data-filter]')];
  let brand = 'all';
  function filterCatalog() {
    const query = search.value.trim().toLowerCase();
    let visible = 0;
    for (const card of cards) {
      card.hidden = !(card.textContent.toLowerCase().includes(query) &&
        (brand === 'all' || card.dataset.brand === brand));
      visible += Number(!card.hidden);
    }
    document.querySelector('#empty').hidden = visible !== 0;
    window.ScrollTrigger?.refresh();
  }
  search.addEventListener('input', filterCatalog);
  for (const button of filters) button.addEventListener('click', () => {
    brand = button.dataset.filter;
    for (const filter of filters) filter.setAttribute('aria-pressed', String(button === filter));
    filterCatalog();
  });
}

const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');
function enhanceMotion() {
  if (!motion.matches || !window.gsap || !window.ScrollTrigger) return;
  gsap.registerPlugin(ScrollTrigger);
  const media = gsap.matchMedia();
  media.add('(prefers-reduced-motion: no-preference)', () => {
    const reveal = document.querySelector('.title-reveal');
    if (reveal) {
      const panel = reveal.querySelector('.title-photo');
      const halfGap = () => panel.offsetHeight / 2;
      const opening = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: {
          trigger: '.hero-wordmark',
          start: 'top 18%',
          end: '+=175',
          scrub: 0.3,
          invalidateOnRefresh: true
        }
      });
      opening.fromTo(reveal.querySelector('.title-first'), { y: halfGap }, { y: 0 }, 0);
      opening.fromTo(reveal.querySelector('.title-last'), { y: () => -halfGap() }, { y: 0 }, 0);
      opening.fromTo(panel, { clipPath: 'inset(49.9% 17% 49.9% 17%)' }, { clipPath: 'inset(0% 0% 0% 0%)' }, 0);
    }
    for (const section of document.querySelectorAll('[data-reveal]')) {
      gsap.from(section, {
        y: 23, duration: 0.6, ease: 'power2.out',
        scrollTrigger: { trigger: section, start: 'top 91%', once: true }
      });
    }
  });
  media.add('(pointer: fine) and (min-width: 850px) and (prefers-reduced-motion: no-preference)', () => {
    if (!window.Lenis) return;
    const lenis = new Lenis({ lerp: 0.14 });
    lenis.on('scroll', ScrollTrigger.update);
    const tick = time => lenis.raf(time * 1000);
    gsap.ticker.add(tick);
    return () => { gsap.ticker.remove(tick); lenis.destroy(); };
  });
}
if ('requestIdleCallback' in window) requestIdleCallback(enhanceMotion, {timeout: 1800});
else setTimeout(enhanceMotion, 200);
