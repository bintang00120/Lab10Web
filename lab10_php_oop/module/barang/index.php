<h2>Daftar Barang</h2>
<?php
try {
    $db = new Database();
    $rows = $db->getAllBarang();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="alert alert-error">Data tidak dapat dimuat. Periksa koneksi database.</div>';
    $rows = [];
}

$h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
?>
<p><a class="btn" href="<?= BASE_URL ?>/barang/tambah">Tambah Barang</a></p>
<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="7">Belum ada data.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $h($r["kode"]) ?></td>
                    <td><?= $h($r["nama"]) ?></td>
                    <td><?= $h($r["kategori"]) ?></td>
                    <td>Rp <?= number_format($r["harga"], 0, ",", ".") ?></td>
                    <td><?= (int) $r["stok"] ?></td>
                    <td>
                        <a class="btn" href="<?= BASE_URL ?>/barang/ubah?id=<?= (int) $r["id"] ?>">Ubah</a>
                        <form class="inline"
                              method="post"
                              action="<?= BASE_URL ?>/barang/hapus"
                              onsubmit="return confirm('Hapus barang ini?');">
                            <input type="hidden" name="id" value="<?= (int) $r["id"] ?>">
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
