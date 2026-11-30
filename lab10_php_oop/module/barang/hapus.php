<?php
// Hapus hanya lewat POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/barang/index");
}
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id !== false && $id > 0) {
    try {
        $db = new Database();
        $_SESSION["flash"] = $db->deleteBarang($id)
            ? "Data barang berhasil dihapus."
            : "Data gagal dihapus.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data.";
    }
}
redirect("/barang/index");
