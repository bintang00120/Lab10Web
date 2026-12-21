<nav>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab10_php_oop/dashboard/profil">Profil</a>
    <a href="/lab10_php_oop/barang/index">Data Barang</a>
    <a href="/lab10_php_oop/barang/cari">Cari Barang</a>
    <a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="/lab10_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/barang/index">Data Barang</a>
    <a href="/lab10_php_oop/barang/cari">Cari Barang</a>
    <a href="/lab10_php_oop/auth/login">Login</a>
    <a href="/lab10_php_oop/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
