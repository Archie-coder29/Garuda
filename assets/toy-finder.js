(() => {
  const finder = document.getElementById('toy-finder');
  if (!finder) return;

  const form = finder.querySelector('[data-toy-finder-form]');
  const button = form.querySelector('button[type="submit"]');
  const status = finder.querySelector('[data-toy-finder-status]');
  const results = finder.querySelector('[data-toy-finder-results]');
  const template = finder.querySelector('[data-toy-finder-result]');

  if (window.location.hash === '#toy-finder') finder.open = true;

  form.addEventListener('submit', async event => {
    event.preventDefault();
    button.disabled = true;
    status.hidden = false;
    status.textContent = 'Finding toys…';
    results.hidden = true;
    results.replaceChildren();

    try {
      const response = await fetch(form.action, { method: 'POST', body: new URLSearchParams(new FormData(form)) });
      if (!response.ok) throw new Error('Toy Finder request failed.');
      const { source, products } = await response.json();
      if (!products.length) {
        status.textContent = 'No in-stock toys match these preferences. Try a different skill or budget.';
        return;
      }

      for (const product of products) {
        const card = template.content.cloneNode(true);
        card.querySelector('[data-toy-href]').href = product.href;
        card.querySelector('[data-toy-image]').src = product.image;
        card.querySelector('[data-toy-name]').textContent = product.name;
        card.querySelector('[data-toy-details]').textContent = [product.age, product.skill].filter(Boolean).join(' · ');
        card.querySelector('[data-toy-price]').textContent = product.price;
        results.append(card);
      }
      results.hidden = false;
      status.textContent = source === 'ai' ? 'AI picks from the current catalog' : 'Catalog matches for your preferences';
    } catch {
      status.textContent = 'The Toy Finder could not load. Please try again.';
    } finally {
      button.disabled = false;
    }
  });
})();
