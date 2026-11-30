<?php
// Integrasi Form + Database (Bagian 6 modul)
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan."
                : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>
    <h2>Form Input User (OOP)</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php $form->displayForm(); ?>
</body>
</html>
