(() => {
  const input = document.getElementById('vehicleSearch');
  const box = document.getElementById('suggestions');
  if (!input || !box) return;

  let timer = null;

  function clearBox() {
    box.innerHTML = '';
    box.style.display = 'none';
  }

  input.addEventListener('input', () => {
    const q = input.value.trim();
    if (timer) clearTimeout(timer);

    if (q.length < 2) {
      clearBox();
      return;
    }

    timer = setTimeout(async () => {
      try {
        const res = await fetch(`api_vehicle_autocomplete.php?q=${encodeURIComponent(q)}`, {
          headers: { 'Accept': 'application/json' }
        });
        const items = await res.json();

        if (!Array.isArray(items) || items.length === 0) {
          clearBox();
          return;
        }

        box.innerHTML = items.map(it => {
          const label = `${it.plate_no} - ${it.make} ${it.model}`;
          return `<div class="s-item" data-value="${label.replace(/"/g,'&quot;')}">${label}</div>`;
        }).join('');
        box.style.display = 'block';

      } catch {
        clearBox();
      }
    }, 250);
  });

  box.addEventListener('click', (e) => {
    const target = e.target.closest('.s-item');
    if (!target) return;
    input.value = target.getAttribute('data-value') || input.value;
    clearBox();
  });

  document.addEventListener('click', (e) => {
    if (e.target === input || box.contains(e.target)) return;
    clearBox();
  });
})();
