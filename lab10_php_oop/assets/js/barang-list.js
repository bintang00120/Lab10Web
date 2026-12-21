/**
 * Daftar barang dengan pencarian (debounce) + pagination via Fetch API.
 * Praktikum 13 - materi tambahan. Semua teks dari server dimasukkan lewat textContent.
 */
(() => {
  const app = document.getElementById('barang-app');
  if (!app) return;

  const apiUrl = app.dataset.api;
  const keywordInput = document.getElementById('keyword');
  const perPageSelect = document.getElementById('per-page');
  const sortSelect = document.getElementById('sort');
  const statusEl = document.getElementById('status');
  const listEl = document.getElementById('barang-list');
  const pagerEl = document.getElementById('pagination');

  let currentPage = 1;
  let debounceTimer = null;
  let controller = null; // membatalkan request lama agar hasil tidak tertukar

  async function loadBarang(page = 1) {
    currentPage = page;
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({
      q: keywordInput.value.trim(),
      page: String(currentPage),
      per_page: perPageSelect.value,
      sort: sortSelect.value,
    });

    statusEl.textContent = 'Memuat data...';
    listEl.setAttribute('aria-busy', 'true');

    try {
      const response = await fetch(`${apiUrl}?${params}`, {
        signal: controller.signal,
        headers: { Accept: 'application/json' },
      });

      let result;
      try {
        result = await response.json();
      } catch (e) {
        throw new Error(`Respons bukan JSON (HTTP ${response.status})`);
      }
      if (!response.ok || !result.success) {
        throw new Error(result.message || `HTTP ${response.status}`);
      }

      currentPage = result.pagination.current_page;
      renderBarang(result.data);
      renderPagination(result.pagination);

      const p = result.pagination;
      statusEl.textContent = p.total === 0
        ? 'Data tidak ditemukan.'
        : `${p.total} data ditemukan. Halaman ${p.current_page} dari ${p.total_pages}.`;
    } catch (error) {
      if (error.name === 'AbortError') return; // request digantikan yang lebih baru
      listEl.textContent = 'Data gagal dimuat.';
      pagerEl.replaceChildren();
      statusEl.textContent = 'Terjadi kesalahan saat mengambil data.';
      console.error(error);
    } finally {
      listEl.removeAttribute('aria-busy');
    }
  }

  function renderBarang(items) {
    listEl.replaceChildren();
    if (items.length === 0) {
      listEl.textContent = 'Data tidak ditemukan.';
      return;
    }

    const table = document.createElement('table');
    table.border = '1';
    table.cellPadding = '6';
    table.style.borderCollapse = 'collapse';

    const head = table.createTHead().insertRow();
    ['Kode', 'Nama', 'Kategori', 'Harga', 'Stok'].forEach((text) => {
      const th = document.createElement('th');
      th.textContent = text;
      head.append(th);
    });

    const body = table.createTBody();
    items.forEach((item) => {
      const row = body.insertRow();
      [
        item.kode,
        item.nama,
        item.kategori,
        Number(item.harga).toLocaleString('id-ID'),
        item.stok,
      ].forEach((value) => {
        row.insertCell().textContent = value; // textContent: bukan HTML
      });
    });
    listEl.append(table);
  }

  function pageButton(label, page, { disabled = false, current = false } = {}) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = label;
    btn.disabled = disabled;
    if (current) btn.setAttribute('aria-current', 'page');
    btn.addEventListener('click', () => loadBarang(page));
    return btn;
  }

  function renderPagination(info) {
    pagerEl.replaceChildren();
    if (info.total_pages <= 1) return;

    pagerEl.append(
      pageButton('Sebelumnya', info.current_page - 1, { disabled: info.current_page <= 1 })
    );

    // Tombol bernomor: tampilkan jendela 5 halaman di sekitar halaman aktif.
    const start = Math.max(1, Math.min(info.current_page - 2, info.total_pages - 4));
    const end = Math.min(info.total_pages, start + 4);
    for (let n = start; n <= end; n++) {
      pagerEl.append(pageButton(String(n), n, { current: n === info.current_page, disabled: n === info.current_page }));
    }

    pagerEl.append(
      pageButton('Berikutnya', info.current_page + 1, { disabled: info.current_page >= info.total_pages })
    );
  }

  // Kata kunci berubah -> tunggu jeda singkat, lalu mulai dari halaman 1.
  keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadBarang(1), 350);
  });
  // Ubah jumlah per halaman / urutan -> kembali ke halaman 1.
  perPageSelect.addEventListener('change', () => loadBarang(1));
  sortSelect.addEventListener('change', () => loadBarang(1));

  loadBarang(1); // muat data awal
})();
