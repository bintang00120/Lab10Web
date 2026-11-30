<h2>Ubah Barang</h2>
<?php
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$errors = [];
$values = null;

try {
    $db = new Database();
    if ($id !== false && $id > 0) {
        $values = $db->getBarang($id);
    }

    if ($values === null) {
        http_response_code(404);
        echo "<p>Data barang tidak ditemukan.</p>";
        return;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        [$values, $errors] = validasiBarang($_POST);
        if (empty($errors)) {
            $updated = $db->updateBarang(
                $id,
                $values["kode"],
                $values["nama"],
                $values["kategori"],
                (int) $values["harga"],
                (int) $values["stok"]
            );
            if ($updated) {
                $_SESSION["flash"] = "Data barang berhasil diubah.";
                redirect("/barang/index");
            }
            $errors[] = ($db->lastErrno === 1062)
                ? "Kode barang sudah digunakan."
                : "Data gagal diubah.";
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="alert alert-error">Terjadi kesalahan pada database.</div>';
    return;
}

buildBarangForm("Simpan Perubahan", $values, $errors)->displayForm();
