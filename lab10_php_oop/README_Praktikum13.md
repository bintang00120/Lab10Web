# Praktikum 13 - Testing, Debugging, Performa, Usability + Pagination AJAX

File yang ditambahkan (semua di dalam `lab10_php_oop/`):

| File | Fungsi |
|---|---|
| `api/barang-list.php` | Endpoint JSON: pencarian + pagination (prepared statement, validasi di server) |
| `assets/js/barang-list.js` | Fetch API, debounce 350 ms, tombol halaman bernomor, pembatalan request lama |
| `module/barang/cari.php` | Halaman daftar (route `barang/cari`) |
| `docs/uji_api.py` | Uji otomatis endpoint (PASS/FAIL), bukti pengujian |
| `docs/seed_data_uji.sql` | 500 data uji (+ perintah pembersihan) |
| `docs/terapkan_patch.py` | Menambah route + menu, dan (opsional) cookie sesi HttpOnly |

Route baru: `/barang/cari` (publik, hanya membaca data).
Endpoint: `GET api/barang-list.php?q=&page=&per_page=(5|10|20)&sort=(terbaru|terlama)`.
