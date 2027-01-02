/* The two-step form on the Kontakt page. Step 1 can be saved with consent, so an unfinished enquiry is not lost. */
(() => {
  'use strict';
  const config = window.jednotkaContact;
  const form = document.querySelector('.jn-steps');
  if (!config || !form) return;
  const MAX_FILE = 5 * 1024 * 1024;
  const FAILED = 'Správu sa nepodarilo odoslať. Skúste to neskôr alebo nám zavolajte.';
  const steps = [...form.querySelectorAll('.jn-steps__step')];
  const progress = form.querySelector('.jn-steps__progress');
  const status = form.querySelector('.jn-steps__status');
  const done = form.querySelector('.jn-steps__done');
  const file = form.querySelector('input[type="file"]');
  const fileText = form.querySelector('.jdn-file__text');
  const fileHint = fileText.textContent;
  // Ties the finished enquiry to its saved first step, which the server then deletes.
  const token = [...window.crypto.getRandomValues(new Uint8Array(16))].map(byte => byte.toString(16).padStart(2, '0')).join('');
  const budget = form.querySelector('#jn-budget');
  const budgetLabel = () => {
    if (budget.value === '0') return 'ešte neviem';
    const amount = `${budget.value.replace(/\B(?=(\d{3})+$)/g, '\u00a0')}\u00a0€`;
    return budget.value === budget.max ? `${amount} a viac` : `do ${amount}`;
  };
  let step = 0;
  let busy = false;
  let moving = false;
  let saved = false;
  let draft = Promise.resolve();

  const show = (message, error = false) => {
    status.textContent = message;
    status.dataset.error = String(error);
    status.hidden = !message;
  };
  const isValid = field => {
    if (field.contains(file)) return !(file.files[0]?.size > MAX_FILE);
    if (field.hasAttribute('data-required')) return Boolean(field.querySelector('input:checked'));
    const input = field.querySelector('[required]');
    return !input || (input.checkValidity() && input.value.trim() !== '');
  };
  const check = field => {
    const valid = isValid(field);
    field.classList.toggle('is-invalid', !valid);
    field.querySelector('input:not([type="file"])')?.setAttribute('aria-invalid', String(!valid));
    return valid;
  };
  const checkStep = () => {
    const invalid = [...steps[step].querySelectorAll('.jdn-field')].filter(field => !check(field));
    invalid[0]?.querySelector('input').focus();
    return !invalid.length;
  };
  // The old content fades out, the new one slides in from the side the visitor is heading to, and the
  // card grows or shrinks with it. `change` swaps the content and returns the element that comes in.
  const slide = async (change, direction) => {
    if (!form.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { change(); return; }
    moving = true;
    const from = form.offsetHeight;
    const old = steps[step].animate({ opacity: [1, 0], transform: ['none', `translateX(${-12 * direction}px)`] }, { duration: 130, easing: 'ease-in', fill: 'forwards' });
    await new Promise(resolve => { setTimeout(resolve, 130); });
    const next = change();
    old.cancel();
    const timing = { duration: 360, easing: 'cubic-bezier(.22, 1, .36, 1)' };
    next.animate({ opacity: [0, 1], transform: [`translateX(${28 * direction}px)`, 'none'] }, timing);
    form.animate({ height: [`${from}px`, `${form.offsetHeight}px`], overflow: ['clip', 'clip'] }, timing);
    moving = false;
  };
  const go = index => slide(() => {
    step = index;
    steps.forEach((element, i) => { element.hidden = i !== index; });
    progress.setAttribute('aria-label', `Krok ${index + 1} z ${steps.length}`);
    progress.dataset.step = String(index + 1);
    show('');
    progress.focus({ preventScroll: true });
    if (form.getBoundingClientRect().top < 0) form.scrollIntoView({ block: 'start' });
    return steps[index];
  }, index > step ? 1 : -1);
  const send = (action, body) => {
    body.append('action', action);
    body.append('nonce', config.nonce);
    body.append('token', token);
    return window.fetch(config.url, { method: 'POST', body, credentials: 'same-origin' });
  };
  const saveDraft = () => {
    const consent = form.elements.consent.checked;
    if (!consent && !saved) return;
    saved = consent;
    const body = new FormData();
    ['name', 'email', 'phone', 'website'].forEach(name => body.append(name, form.elements[name].value));
    body.append('consent', consent ? '1' : '');
    // One after another, so the last answer wins. A failed save never stops the visitor.
    draft = draft.then(() => send('jednotka_contact_draft', body)).catch(() => {});
  };
  const submit = async () => {
    busy = true;
    const button = steps[step].querySelector('.jdn-button');
    button.disabled = true;
    show('Odosielame správu…');
    try {
      const body = new FormData(form);
      const interests = body.getAll('interest').join(', ');
      body.set('interest', interests);
      body.set('budget', budget.value === '0' ? '' : budgetLabel());
      body.delete('consent');
      if (!file.files.length) body.delete('attachment');
      await draft;
      const response = await send('jednotka_contact', body);
      const result = await response.json();
      if (!response.ok || result.success !== true) { show(result.data?.message || FAILED, true); return; }
      done.querySelector('strong').textContent = form.elements.email.value.trim();
      await slide(() => {
        form.replaceChildren(done);
        done.hidden = false;
        done.focus({ preventScroll: true });
        if (form.getBoundingClientRect().top < 0) form.scrollIntoView({ block: 'center' });
        return done;
      }, 1);
    } catch {
      show(FAILED, true);
    } finally {
      busy = false;
      button.disabled = false;
    }
  };

  form.addEventListener('submit', event => {
    event.preventDefault();
    if (busy || moving || !checkStep()) return;
    if (step === 0) { saveDraft(); go(1); } else submit();
  });
  // Taking the consent back deletes the saved first step.
  form.elements.consent.addEventListener('change', event => { if (!event.target.checked) saveDraft(); });
  form.querySelector('.jn-steps__back').addEventListener('click', () => { if (!busy && !moving) go(0); });
  budget.addEventListener('input', () => {
    budget.previousElementSibling.querySelector('span').textContent = budgetLabel();
    budget.setAttribute('aria-valuetext', budgetLabel());
    budget.style.setProperty('--fill', `${budget.value / budget.max * 100}%`);
  });
  const recheck = event => {
    const field = event.target.closest('.jdn-field');
    if (field?.classList.contains('is-invalid')) check(field);
  };
  form.addEventListener('input', recheck);
  form.addEventListener('change', recheck);
  file.addEventListener('change', () => {
    fileText.textContent = file.files[0]?.name || fileHint;
    file.closest('.jdn-file').classList.toggle('is-filled', Boolean(file.files.length));
    check(file.closest('.jdn-field'));
  });

  /* Service buttons link here with ?oblast=… */
  const wanted = new URLSearchParams(window.location.search).get('oblast');
  if (wanted) form.querySelectorAll('[data-service]').forEach(input => { input.checked = input.dataset.service === wanted; });
})();
