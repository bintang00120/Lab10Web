<?php
// module/barang/api-demo.php - halaman demo Fetch API (Praktikum 12)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sudahLogin = isset($_SESSION['user']);
// Folder project terdeteksi otomatis dari lokasi index.php (tidak perlu diubah).
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<h2>Daftar Barang dari API</h2>

<div id="api-config" hidden
     data-base="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>"
     data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"></div>

<p>
    Status:
    <?= $sudahLogin
        ? 'sudah login (boleh menambah, mengubah, dan menghapus barang)'
        : 'belum login (hanya bisa membaca; menyimpan akan ditolak dengan status 401)' ?>
</p>

<div id="daftar-barang" aria-live="polite">Data akan dimuat...</div>

<h3>Tambah / Ubah Barang</h3>
<form id="form-barang">
    <input type="hidden" id="barang-id" value="">

    <label for="kode">Kode</label>
    <input type="text" id="kode" maxlength="100" required>

    <label for="nama">Nama</label>
    <input type="text" id="nama" maxlength="100" required>

    <label for="kategori">Kategori</label>
    <input type="text" id="kategori" maxlength="100" required>

    <label for="harga">Harga</label>
    <input type="number" id="harga" min="0" step="any" required>

    <label for="stok">Stok</label>
    <input type="number" id="stok" min="0" step="1" required>

    <button type="submit" id="tombol-simpan">Simpan Barang</button>
    <button type="button" id="tombol-batal" hidden>Batal</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/js/barang-api.js" defer></script>
