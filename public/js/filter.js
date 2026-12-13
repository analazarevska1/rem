// Search and category filter over cards already on the page. Hidden amounts still count.
export function initFilters(bar) {
  const search = bar.querySelector('[data-filter-search]');
  const category = bar.querySelector('[data-filter-category]');
  const items = [...document.querySelectorAll('[data-filter-item]')];
  const none = document.querySelector('[data-no-match]');

  function apply() {
    const text = search.value.trim().toLowerCase();
    let shown = 0;
    items.forEach((item) => {
      const match = item.dataset.search.includes(text) && (!category.value || item.dataset.category === category.value);
      item.hidden = !match;
      if (match) shown += 1;
    });
    if (none) none.hidden = shown > 0;
  }

  search.addEventListener('input', apply);
  category.addEventListener('change', apply);
  apply();
}
