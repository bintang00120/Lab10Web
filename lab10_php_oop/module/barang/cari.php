<?php
// Halaman daftar barang dengan pencarian + pagination (AJAX). Route: barang/cari
$apiUrl = BASE_URL . "/api/barang-list.php";
$jsUrl  = BASE_URL . "/assets/js/barang-list.js";
?>
<section class="container" id="barang-app"
         data-api="<?= htmlspecialchars($apiUrl, ENT_QUOTES, "UTF-8") ?>">
    <h2>Cari Barang</h2>

    <label for="keyword">Cari barang</label>
    <input type="search" id="keyword" maxlength="100" autocomplete="off"
           placeholder="Ketik nama, kode, atau kategori...">

    <label for="per-page">Per halaman</label>
    <select id="per-page">
        <option value="5">5</option>
        <option value="10" selected>10</option>
        <option value="20">20</option>
    </select>

    <label for="sort">Urutan</label>
    <select id="sort">
        <option value="terbaru" selected>Terbaru</option>
        <option value="terlama">Terlama</option>
    </select>

    <p id="status" aria-live="polite"></p>
    <div id="barang-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>
<script src="<?= htmlspecialchars($jsUrl, ENT_QUOTES, "UTF-8") ?>"></script>
