/**
 * assets/js/barang-api.js - Praktikum 12
 * Konfigurasi dibaca dari <div id="api-config" data-base data-csrf> di api-demo.php.
 */
(function () {
  'use strict';

  const config = document.getElementById('api-config');
  const BASE = config ? config.dataset.base : '';
  const CSRF = config ? config.dataset.csrf : '';
  const API_URL = BASE + '/api/barang.php';

  const container = document.getElementById('daftar-barang');
  const form = document.getElementById('form-barang');
  const pesan = document.getElementById('pesan-api');
  const f = {
    id: document.getElementById('barang-id'),
    kode: document.getElementById('kode'),
    nama: document.getElementById('nama'),
    kategori: document.getElementById('kategori'),
    harga: document.getElementById('harga'),
    stok: document.getElementById('stok'),
  };
  const tombolSimpan = document.getElementById('tombol-simpan');
  const tombolBatal = document.getElementById('tombol-batal');

  async function request(url, options = {}) {
    const response = await fetch(url, { credentials: 'same-origin', ...options });
    let result;
    try {
      result = await response.json();
    } catch (e) {
      throw new Error('Respons server bukan JSON yang valid (HTTP ' + response.status + ')');
    }
    if (!response.ok || result.success === false) {
      throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
  }

  function jsonOptions(method, payload) {
    return {
      method: method,
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
      body: JSON.stringify(payload),
    };
  }

  function tampilPesan(teks, error = false) {
    pesan.textContent = teks;
    pesan.className = error ? 'pesan-error' : 'pesan-ok';
  }

  function resetForm() {
    form.reset();
    f.id.value = '';
    tombolSimpan.textContent = 'Simpan Barang';
    tombolBatal.hidden = true;
  }

  function sel(teks, tag = 'td') {
    const el = document.createElement(tag);
    el.textContent = teks; // textContent => aman dari XSS
    return el;
  }

  // ---------- GET ----------
  async function loadBarang() {
    container.textContent = 'Memuat data...';
    try {
      const result = await request(API_URL);
      if (result.data.length === 0) {
        container.textContent = 'Belum ada barang.';
        return;
      }

      const table = document.createElement('table');
      table.border = '1';
      const head = document.createElement('tr');
      ['Kode', 'Nama', 'Kategori', 'Harga', 'Stok', 'Aksi'].forEach((h) => head.appendChild(sel(h, 'th')));
      table.appendChild(head);

      result.data.forEach((b) => {
        const tr = document.createElement('tr');
        tr.append(sel(b.kode), sel(b.nama), sel(b.kategori), sel(b.harga), sel(b.stok));

        const aksi = document.createElement('td');
        const btnEdit = document.createElement('button');
        const btnHapus = document.createElement('button');
        btnEdit.type = btnHapus.type = 'button';
        btnEdit.textContent = 'Edit';
        btnHapus.textContent = 'Hapus';
        btnEdit.addEventListener('click', () => mulaiEdit(b));
        btnHapus.addEventListener('click', () => hapusBarang(b));
        aksi.append(btnEdit, btnHapus);
        tr.appendChild(aksi);
        table.appendChild(tr);
      });

      container.replaceChildren(table);
    } catch (error) {
      container.textContent = 'Gagal memuat data: ' + error.message;
      console.error(error);
    }
  }

  function mulaiEdit(b) {
    f.id.value = b.id;
    f.kode.value = b.kode;
    f.nama.value = b.nama;
    f.kategori.value = b.kategori;
    f.harga.value = b.harga;
    f.stok.value = b.stok;
    tombolSimpan.textContent = 'Perbarui Barang';
    tombolBatal.hidden = false;
    f.kode.focus();
  }

  // ---------- DELETE ----------
  async function hapusBarang(b) {
    if (!window.confirm('Hapus barang "' + b.nama + '"?')) return;
    tampilPesan('Menghapus data...');
    try {
      const result = await request(API_URL + '?id=' + encodeURIComponent(b.id), jsonOptions('DELETE', {}));
      tampilPesan(result.message);
      await loadBarang();
    } catch (error) {
      tampilPesan('Gagal: ' + error.message, true);
    }
  }

  // ---------- POST / PUT ----------
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {
      kode: f.kode.value.trim(),
      nama: f.nama.value.trim(),
      kategori: f.kategori.value.trim(),
      harga: f.harga.value,
      stok: f.stok.value,
    };
    const sedangEdit = f.id.value !== '';

    tampilPesan('Mengirim data...');
    try {
      const result = sedangEdit
        ? await request(API_URL + '?id=' + encodeURIComponent(f.id.value), jsonOptions('PUT', payload))
        : await request(API_URL, jsonOptions('POST', payload));
      tampilPesan(result.message);
      resetForm();
      await loadBarang();
    } catch (error) {
      tampilPesan('Gagal: ' + error.message, true);
    }
  });

  tombolBatal.addEventListener('click', resetForm);
  document.addEventListener('DOMContentLoaded', loadBarang);
})();
