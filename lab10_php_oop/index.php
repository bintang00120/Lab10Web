<?php
/**
 * Front controller: semua request masuk lewat file ini.
 * Router memakai whitelist route.
 */
ob_start();
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

/** Redirect aman (membersihkan output template yang sudah di-buffer). */
function redirect($path)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header("Location: " . BASE_URL . $path);
    exit;
}

// ---- Ambil path ----
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    // cadangan bila PATH_INFO tidak tersedia
    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if (strpos($uri, BASE_URL) === 0) {
        $uri = substr($uri, strlen(BASE_URL));
    }
    $path = preg_replace('#^/index\.php#', '', $uri);
}
if (trim($path, "/") === "") {
    $path = "/barang/index";
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "barang";
$page     = $segments[1] ?? "index";

// ---- Whitelist route ----
$routes = [
    "barang/index"     => __DIR__ . "/module/barang/index.php",
    "barang/tambah"    => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"      => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"     => __DIR__ . "/module/barang/hapus.php",
    "barang/cari"     => __DIR__ . "/module/barang/cari.php",
    "barang/api-demo"  => __DIR__ . "/module/barang/api-demo.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];
$routeKey = $module . "/" . $page;

// ---- Route yang wajib login ----
$protectedRoutes = [
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "dashboard/index",
    "dashboard/profil",
    "admin/kelola",
];
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// ---- Route khusus admin (dicek di sisi server) ----
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey]) && is_file($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
