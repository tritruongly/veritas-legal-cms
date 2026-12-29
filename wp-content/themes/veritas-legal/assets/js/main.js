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

document.querySelectorAll('[data-copy]').forEach((btn) => {
  btn.addEventListener('click', async () => {
    const value = btn.getAttribute('data-copy') || '';
    try {
      await navigator.clipboard.writeText(value);
      const original = btn.textContent;
      btn.textContent = btn.dataset.done || original;
      btn.classList.add('is-done');
      setTimeout(() => { btn.textContent = original; btn.classList.remove('is-done'); }, 1500);
    } catch (e) { /* clipboard unavailable */ }
  });
});

const leadForm = document.querySelector('[data-lead-form]');
const topicInput = document.querySelector('[data-lead-topic]');
const topicBox = document.querySelector('[data-lead-topic-box]');
const topicLabel = document.querySelector('[data-lead-topic-label]');
const messageField = document.querySelector('[data-lead-message]');
const setTopic = (topic) => {
  if (!topicInput || !topicBox || !topicLabel) return;
  topicInput.value = topic;
  topicLabel.textContent = topic;
  topicBox.hidden = !topic;
  if (topic) sessionStorage.setItem('vl_topic', topic);
  else sessionStorage.removeItem('vl_topic');
};
if (topicInput && !topicInput.value && sessionStorage.getItem('vl_topic')) setTopic(sessionStorage.getItem('vl_topic'));
document.querySelector('[data-lead-topic-clear]')?.addEventListener('click', () => {
  setTopic('');
  messageField?.focus();
});
document.querySelector('[data-lead-unsure]')?.addEventListener('click', () => {
  if (messageField) messageField.placeholder = messageField.dataset.unsure || messageField.placeholder;
});
document.querySelectorAll('.wp-block-details').forEach((item) => {
  const summary = item.querySelector('summary');
  if (!summary || !leadForm) return;
  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'btn btn--light faq-ask';
  btn.textContent = leadForm.dataset.ask || 'Gửi yêu cầu';
  btn.addEventListener('click', () => {
    setTopic(summary.textContent.trim());
    leadForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    messageField?.focus();
  });
  item.after(btn);
});
if (leadForm) {
  const status = document.querySelector('[data-lead-status]');
  const submit = leadForm.querySelector('[data-lead-submit]');
  const showError = (name, text) => {
    const field = leadForm.querySelector(`[name="${name}"]`);
    const box = document.getElementById(`lead-${name}-error`);
    if (field) field.setAttribute('aria-invalid', text ? 'true' : 'false');
    if (box) box.textContent = text || '';
  };
  leadForm.addEventListener('submit', async (event) => {
    const phone = (leadForm.phone.value || '').replace(/[^\d+]/g, '');
    const email = (leadForm.email.value || '').trim();
    const message = (leadForm.message.value || '').trim();
    showError('phone', /^\+?\d{9,14}$/.test(phone) ? '' : leadForm.dataset.phoneError);
    showError('email', email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? leadForm.dataset.emailError : '');
    showError('message', message ? '' : leadForm.dataset.messageError);
    if (leadForm.querySelector('[aria-invalid="true"]')) {
      event.preventDefault();
      leadForm.querySelector('[aria-invalid="true"]')?.focus();
      return;
    }
    if (!window.fetch) return;
    event.preventDefault();
    if (submit) { submit.disabled = true; submit.textContent = leadForm.dataset.sending || submit.textContent; }
    try {
      const response = await fetch(leadForm.action, { method: 'POST', body: new FormData(leadForm), credentials: 'same-origin' });
      location.href = response.url;
    } catch (e) {
      if (status) { status.hidden = false; status.textContent = leadForm.dataset.unknown || ''; }
      if (submit) { submit.disabled = false; submit.textContent = leadForm.dataset.label || submit.textContent; }
    }
  });
}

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
