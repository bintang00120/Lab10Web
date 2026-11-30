<?php
// Latihan 3 - uji koneksi dan operasi class Database
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $email = "uji" . time() . "@example.com";
    echo $db->insertUser("User Uji", $email) ? "Insert berhasil.<br>" : "Insert gagal.<br>";

    $users = $db->getAllUsers();
    echo "<pre>" . htmlspecialchars(print_r($users, true)) . "</pre>";

    // Uji input berisi tanda kutip (aman karena prepared statement)
    $db->insertUser("O'Reilly \"Test\"", "kutip" . time() . "@example.com");
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
