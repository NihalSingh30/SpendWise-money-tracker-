(() => {
  const type = document.getElementById('entry-type');
  const category = document.getElementById('entry-category');
  if (!type || !category) return;
  function updateCategories() {
    for (const option of category.options) {
      const visible = option.dataset.type === type.value;
      option.hidden = !visible;
      option.disabled = !visible;
    }
    if (category.selectedOptions[0]?.disabled || !category.value) {
      category.value = Array.from(category.options).find(option => !option.disabled)?.value ?? '';
    }
  }
  type.addEventListener('change', updateCategories);
  updateCategories();
})();
