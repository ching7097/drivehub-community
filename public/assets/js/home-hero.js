document.addEventListener('DOMContentLoaded', () => {
  const rotor = document.querySelector('[data-hero-rotor]');
  if (!rotor) {
    return;
  }
  const imgs = [
    ...rotor.querySelectorAll('.home-hero-premium__slide'),
    ...rotor.querySelectorAll('.home-live-hero__slide-img'),
  ];
  if (imgs.length < 2) {
    return;
  }
  let i = 0;
  window.setInterval(() => {
    imgs[i].classList.remove('is-on');
    i = (i + 1) % imgs.length;
    imgs[i].classList.add('is-on');
  }, 4500);
});
