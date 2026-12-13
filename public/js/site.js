// Before / after slider and room tabs.
const transform = document.querySelector('[data-transform]');
if (transform) {
  transform.addEventListener('input', (event) => {
    event.target.closest('.slider')?.style.setProperty('--position', `${event.target.value}%`);
  });
  const buttons = transform.querySelectorAll('[data-room]');
  buttons.forEach((button) => button.addEventListener('click', () => {
    buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
    transform.querySelectorAll('[data-panel]').forEach((panel) => {
      panel.hidden = panel.dataset.panel !== button.dataset.room;
    });
  }));
}

// Selected property carousel.
const carousel = document.querySelector('[data-carousel]');
if (carousel) {
  const slides = carousel.querySelectorAll('[data-slide]');
  const current = carousel.querySelector('[data-current]');
  let index = 0;
  carousel.querySelectorAll('[data-step]').forEach((button) => button.addEventListener('click', () => {
    index = (index + Number(button.dataset.step) + slides.length) % slides.length;
    slides.forEach((slide, i) => { slide.hidden = i !== index; });
    current.textContent = String(index + 1).padStart(2, '0');
  }));
}
