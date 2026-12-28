const menuBtn = document.querySelector('.header__menu');
const nav = document.getElementById('nav');
if (menuBtn && nav) {
  menuBtn.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    menuBtn.setAttribute('aria-expanded', open);
  });
}

document.addEventListener('click', (event) => {
  const lang = document.querySelector('.lang[open]');
  if (lang && !lang.contains(event.target)) lang.open = false;
});

document.querySelectorAll('.chip').forEach((chip) => {
  chip.addEventListener('click', () => {
    document.querySelector('.chip.is-active')?.classList.remove('is-active');
    chip.classList.add('is-active');
  });
});

const copyBtn = document.querySelector('[data-copy-link]');
if (copyBtn) {
  copyBtn.addEventListener('click', () => {
    navigator.clipboard?.writeText(location.href);
    copyBtn.classList.add('is-done');
    setTimeout(() => copyBtn.classList.remove('is-done'), 1500);
  });
}

const tocLinks = document.querySelectorAll('.toc a');
if (tocLinks.length) {
  const sections = [...tocLinks].map((a) => document.querySelector(a.getAttribute('href')));
  const onScroll = () => {
    let current = 0;
    sections.forEach((s, i) => { if (s && s.getBoundingClientRect().top < 160) current = i; });
    tocLinks.forEach((a, i) => a.classList.toggle('is-active', i === current));
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}
