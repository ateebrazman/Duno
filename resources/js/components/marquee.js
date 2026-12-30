import { ScrollTrigger, gsap, prefersReducedMotion } from '../core/motion';

export function initMarquees(root, cleanups) {
  if (prefersReducedMotion()) return;

  root.querySelectorAll('.marquee').forEach((marquee) => {
    const track = marquee.querySelector('.marquee__track');
    if (!track) return;

    const sparks = marquee.querySelectorAll('.marquee__spark');
    let offset = 0;
    let dir = -1;
    let boost = 0;

    const st = ScrollTrigger.create({
      trigger: marquee,
      start: 'top bottom',
      end: 'bottom top',
      onUpdate: (self) => {
        dir = self.direction === 1 ? -1 : 1;
        boost = Math.min(Math.abs(self.getVelocity()) / 220, 9);
      },
    });

    const tick = (_time, deltaMs) => {
      if (!st.isActive) return;
      const halfWidth = track.scrollWidth / 2;
      if (!halfWidth) return;

      offset += dir * (0.045 + boost * 0.05) * deltaMs;
      boost *= 0.92;
      if (offset <= -halfWidth) offset += halfWidth;
      if (offset > 0) offset -= halfWidth;

      gsap.set(track, { x: offset });
      gsap.set(sparks, { rotation: offset * 0.4 });
    };

    gsap.ticker.add(tick);
    cleanups.push(() => {
      gsap.ticker.remove(tick);
      st.kill();
    });
  });
}
