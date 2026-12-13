import { initBuilder } from './invest.js';
import { initFilters } from './filter.js';

const builder = document.querySelector('[data-builder]');
if (builder) initBuilder(builder);

const filters = document.querySelector('[data-filters]');
if (filters) initFilters(filters);

// "Are you sure?" for cancel and disable.
document.addEventListener('submit', (event) => {
  const message = event.target.dataset.confirm;
  if (message && !window.confirm(message)) event.preventDefault();
});

document.addEventListener('click', async (event) => {
  const button = event.target.closest('[data-copy]');
  if (!button) return;
  const { href } = document.getElementById(button.dataset.copy);
  try {
    await navigator.clipboard.writeText(href);
  } catch {
    // plain http over Wi-Fi has no clipboard API
    const field = document.body.appendChild(document.createElement('textarea'));
    field.value = href;
    field.select();
    document.execCommand('copy');
    field.remove();
  }
  button.textContent = button.dataset.copied;
});

// An administrator has no capital.
const role = document.querySelector('[data-role]');
if (role) {
  const capital = document.querySelector('[data-capital-input]');
  const sync = () => {
    capital.disabled = role.value === 'admin';
    capital.required = role.value !== 'admin';
  };
  role.addEventListener('change', sync);
  sync();
}
