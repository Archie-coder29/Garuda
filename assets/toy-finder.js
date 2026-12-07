(() => {
  const finder = document.getElementById('toy-finder');
  if (!finder) return;

  const form = finder.querySelector('[data-toy-finder-form]');
  const prompt = form.elements.namedItem('prompt');
  const button = form.querySelector('button[type="submit"]');
  const status = finder.querySelector('[data-toy-finder-status]');
  const results = finder.querySelector('[data-toy-finder-results]');
  const template = finder.querySelector('[data-toy-finder-result]');

  if (window.location.hash === '#toy-finder') finder.open = true;

  for (const example of form.querySelectorAll('[data-toy-example]')) {
    example.addEventListener('click', () => {
      prompt.value = example.dataset.toyExample;
      prompt.focus();
    });
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    button.disabled = true;
    status.hidden = false;
    status.textContent = 'Sedang mencari mainan yang cocok...';
    results.hidden = true;
    results.replaceChildren();

    try {
      const response = await fetch(form.action, { method: 'POST', body: new URLSearchParams(new FormData(form)) });
      const { status: outcome, products, error } = await response.json();
      if (!response.ok) {
        status.textContent = error || 'Rekomendasi belum bisa dimuat. Coba lagi sebentar.';
        return;
      }
      if (!products.length) {
        status.textContent = 'Saat ini belum ada produk yang tersedia di stok toko.';
        return;
      }

      for (const product of products) {
        const card = template.content.cloneNode(true);
        card.querySelector('[data-toy-href]').href = product.href;
        card.querySelector('[data-toy-image]').src = product.image;
        card.querySelector('[data-toy-name]').textContent = product.name;
        card.querySelector('[data-toy-details]').textContent = [product.age, product.skill].filter(Boolean).join(' \u00b7 ');
        const price = card.querySelector('[data-toy-price]');
        price.textContent = product.price + (product.over_budget ? ' · Di atas budget' : '');
        const ageNote = card.querySelector('[data-toy-age-note]');
        if (ageNote) ageNote.hidden = !product.age_outside_range;
        const reason = card.querySelector('[data-toy-reason]');
        reason.classList.toggle('block', Boolean(product.reason));
        reason.textContent = product.reason;
        if (product.play_idea) {
          const playIdea = card.querySelector('[data-toy-play]');
          playIdea.hidden = false;
          playIdea.classList.add('block');
          playIdea.textContent = 'Ide bermain: ' + product.play_idea;
        }
        results.append(card);
      }
      results.hidden = false;
      status.textContent = outcome === 'catalog' ? 'Pilihan terdekat di katalog' : 'Pilihan paling relevan untuk ceritamu';
    } catch {
      status.textContent = 'Rekomendasi belum bisa dimuat. Coba lagi sebentar.';
    } finally {
      button.disabled = false;
    }
  });
})();
