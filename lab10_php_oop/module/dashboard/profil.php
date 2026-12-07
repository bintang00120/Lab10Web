<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Nama</th><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><th>Role</th><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
<p><a href="/lab10_php_oop/dashboard/index">Kembali ke Dashboard</a></p>
