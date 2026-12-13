import { formatter, split } from './money.js';

// The investing screen. Convenience only: every rule is checked again on the server.
export function initBuilder(form) {
  const money = formatter(form.dataset);
  const budget = Number(form.dataset.budget); // cents
  const capital = Number(form.dataset.capital);
  const picks = [...form.querySelectorAll('[data-pick]')];
  const $ = (selector) => document.querySelector(selector);

  const euros = (pick) => Math.max(0, Math.floor(Number(pick.querySelector('[data-amount]').value) || 0));
  const set = (pick, value) => { pick.querySelector('[data-amount]').value = value || ''; };
  const placed = () => picks.reduce((sum, p) => sum + euros(p) * 100, 0);
  const chosen = () => picks.filter((p) => euros(p) > 0 || p.hasAttribute('data-preselected'));

  function render() {
    const total = placed();
    const free = budget - total;
    const over = free < 0;

    picks.forEach((p) => p.classList.toggle('is-chosen', euros(p) > 0 || p.hasAttribute('data-preselected')));
    $('[data-placed]').textContent = money(total);
    $('[data-free-title]').textContent = over ? form.dataset.overLabel : form.dataset.freeLabel;
    $('[data-free]').textContent = money(Math.abs(free));
    $('[data-free-box]').classList.toggle('is-over', over);
    $('[data-dock-bar]').style.setProperty('--w', `${budget ? Math.min(100, (total / budget) * 100) : 0}%`);

    $('[data-capital-free]').textContent = money(free);
    $('[data-capital-free]').classList.toggle('is-over', over);
    $('[data-capital-placing]').style.setProperty('--w', `${capital ? (Math.min(total, budget) / capital) * 100 : 0}%`);

    const send = $('[data-send-button]');
    send.textContent = form.dataset.send.replace(':amount', money(total));
    send.disabled = total <= 0 || over;
    $('[data-spread]').disabled = free < 100 || chosen().length === 0;
  }

  form.addEventListener('input', render);

  form.addEventListener('click', (event) => {
    const rest = () => Math.max(0, Math.floor((budget - placed()) / 100));

    const add = event.target.closest('[data-add-rest]');
    if (add) {
      const pick = add.closest('[data-pick]');
      set(pick, euros(pick) + rest());
      render();
    }

    if (event.target.closest('[data-spread]')) {
      const targets = chosen();
      if (targets.length) {
        split(rest(), targets.length).forEach((share, i) => set(targets[i], euros(targets[i]) + share));
        render();
      }
    }
  });

  const preselected = form.querySelector('[data-preselected]');
  if (preselected) {
    preselected.scrollIntoView({ block: 'center' });
    preselected.querySelector('[data-amount]').focus({ preventScroll: true });
  }

  render();
}
