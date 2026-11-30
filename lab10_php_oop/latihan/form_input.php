<?php
// Latihan 2 - Pengembangan Form (date, required, default value, halaman penerima POST)
require_once __DIR__ . '/../class/Form.php';

$h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan",
]);
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha",
], ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling",
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Cikarang"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
</head>
<body>
    <h2>Form Input Mahasiswa</h2>
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h3>Data yang dikirim</h3>
        <ul>
            <li>Nama: <?= $h($_POST["nama"] ?? "") ?></li>
            <li>Email: <?= $h($_POST["email"] ?? "") ?></li>
            <li>Tanggal lahir: <?= $h($_POST["tgl_lahir"] ?? "") ?></li>
            <li>Jenis kelamin: <?= $h($_POST["jenis_kelamin"] ?? "") ?></li>
            <li>Agama: <?= $h($_POST["agama"] ?? "") ?></li>
            <li>Hobi: <?= $h(implode(", ", $_POST["hobi"] ?? [])) ?></li>
            <li>Alamat: <?= $h($_POST["alamat"] ?? "") ?></li>
        </ul>
        <hr>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</body>
</html>
