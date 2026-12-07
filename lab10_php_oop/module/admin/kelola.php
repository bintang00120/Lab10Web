<?php
// Akses sudah dibatasi di router; dipanggil lagi sebagai lapisan kedua.
Auth::requireRole("admin");
$db    = new Database();
$users = $db->getAllUsers();
?>
<h2>Kelola Pengguna (Admin)</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>
