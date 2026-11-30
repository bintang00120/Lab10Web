<h2>Tambah Barang</h2>
<?php
require_once __DIR__ . "/_form.php";

$values = [
    "kode"     => "",
    "nama"     => "",
    "kategori" => "Elektronik",
    "harga"    => "",
    "stok"     => "",
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = validasiBarang($_POST);
    if (empty($errors)) {
        try {
            $db = new Database();
            $saved = $db->insertBarang(
                $values["kode"],
                $values["nama"],
                $values["kategori"],
                (int) $values["harga"],
                (int) $values["stok"]
            );
            if ($saved) {
                $_SESSION["flash"] = "Data barang berhasil disimpan.";
                redirect("/barang/index");
            }
            $errors[] = ($db->lastErrno === 1062)
                ? "Kode barang sudah digunakan."
                : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

buildBarangForm("Simpan", $values, $errors)->displayForm();
