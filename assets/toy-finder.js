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
      if (outcome === 'unavailable') {
        status.textContent = 'AI Toy Finder sedang tidak tersedia. Coba lagi sebentar.';
        return;
      }
      if (outcome === 'needs_age') {
        status.textContent = 'Berapa usia anaknya? Tambahkan satu usia ke ceritamu, misalnya 4 tahun atau 18 bulan.';
        prompt.focus();
        return;
      }
      if (!products.length) {
        status.textContent = 'Belum ada mainan dalam stok yang cocok dengan ceritamu. Coba ubah budget atau kebutuhanmu.';
        return;
      }

      for (const product of products) {
        const card = template.content.cloneNode(true);
        card.querySelector('[data-toy-href]').href = product.href;
        card.querySelector('[data-toy-image]').src = product.image;
        card.querySelector('[data-toy-name]').textContent = product.name;
        card.querySelector('[data-toy-details]').textContent = [product.age, product.skill].filter(Boolean).join(' \u00b7 ');
        card.querySelector('[data-toy-price]').textContent = product.price;
        card.querySelector('[data-toy-reason]').textContent = product.reason;
        card.querySelector('[data-toy-play]').textContent = 'Ide bermain: ' + product.play_idea;
        results.append(card);
      }
      results.hidden = false;
      status.textContent = 'Rekomendasi untuk ceritamu';
    } catch {
      status.textContent = 'Rekomendasi belum bisa dimuat. Coba lagi sebentar.';
    } finally {
      button.disabled = false;
    }
  });
})();
