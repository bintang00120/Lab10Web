<?php
/**
 * api/barang.php - REST API data barang (Praktikum 12)
 *
 * GET    /api/barang.php          -> daftar barang          (publik)
 * GET    /api/barang.php?id=5     -> satu barang            (publik)
 * POST   /api/barang.php          -> tambah barang          (login + CSRF)
 * PUT    /api/barang.php?id=5     -> ganti seluruh data     (login + CSRF)
 * PATCH  /api/barang.php?id=5     -> ubah sebagian data     (login + CSRF)
 * DELETE /api/barang.php?id=5     -> hapus barang           (login + CSRF)
 */

// config.php dimuat sendiri oleh constructor Database.
require_once __DIR__ . '/../class/Database.php';

// Warning/notice PHP tidak boleh tercetak ke respons JSON (detail cukup di error_log).
ini_set('display_errors', '0');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// true = PUT/PATCH/DELETE hanya untuk role admin (sesuaikan dengan session Praktikum 11)
const HANYA_ADMIN_UNTUK_UBAH_HAPUS = false;

function jsonResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        jsonResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
}

function requireAdminIfNeeded(): void
{
    if (!HANYA_ADMIN_UNTUK_UBAH_HAPUS) {
        return;
    }
    $user = $_SESSION['user'];
    $role = is_array($user) ? ($user['role'] ?? null) : ($_SESSION['role'] ?? null);
    if ($role !== 'admin') {
        jsonResponse(403, ['success' => false, 'message' => 'Anda tidak memiliki izin untuk aksi ini']);
    }
}

function requireCsrf(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $headerToken  = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $headerToken)) {
        jsonResponse(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

function readJsonBody(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        jsonResponse(400, ['success' => false, 'message' => 'Body request harus berupa JSON yang valid']);
    }
    return $data;
}

function getValidId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        jsonResponse(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    return $id;
}

// Validasi data barang. $wajib = true untuk POST & PUT (semua field harus ada).
function validasiBarang(array $input, bool $wajib): array
{
    $hasil  = [];
    $errors = [];

    foreach (['kode', 'nama', 'kategori'] as $f) {
        if (array_key_exists($f, $input)) {
            if (!is_string($input[$f]) || trim($input[$f]) === '') {
                $errors[$f] = ucfirst($f) . ' wajib diisi (teks)';
            } elseif (mb_strlen(trim($input[$f])) > 100) {
                $errors[$f] = ucfirst($f) . ' maksimal 100 karakter';
            } else {
                $hasil[$f] = trim($input[$f]);
            }
        } elseif ($wajib) {
            $errors[$f] = ucfirst($f) . ' wajib diisi';
        }
    }

    if (array_key_exists('harga', $input)) {
        if (!is_numeric($input['harga']) || (float)$input['harga'] < 0) {
            $errors['harga'] = 'Harga harus berupa angka >= 0';
        } else {
            $hasil['harga'] = (float)$input['harga'];
        }
    } elseif ($wajib) {
        $errors['harga'] = 'Harga wajib diisi';
    }

    if (array_key_exists('stok', $input)) {
        if (filter_var($input['stok'], FILTER_VALIDATE_INT) === false || (int)$input['stok'] < 0) {
            $errors['stok'] = 'Stok harus berupa bilangan bulat >= 0';
        } else {
            $hasil['stok'] = (int)$input['stok'];
        }
    } elseif ($wajib) {
        $errors['stok'] = 'Stok wajib diisi';
    }

    if (!$wajib && !$hasil && !$errors) {
        $errors['body'] = 'Minimal satu field harus dikirim';
    }

    if ($errors) {
        jsonResponse(400, [
            'success' => false,
            'message' => implode('; ', $errors),
            'errors'  => $errors,
        ]);
    }
    return $hasil;
}

/* ---------- Routing berdasarkan HTTP method ---------- */
$method   = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    jsonResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $barang = $db->apiGetBarangById(getValidId());
                if ($barang === null) {
                    jsonResponse(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
                }
                jsonResponse(200, ['success' => true, 'data' => $barang]);
            }
            jsonResponse(200, ['success' => true, 'data' => $db->apiGetAllBarang()]);
            break;

        case 'POST':
            requireLogin();
            requireCsrf();
            $d = validasiBarang(readJsonBody(), true);
            $newId = $db->apiCreateBarang($d['kode'], $d['nama'], $d['kategori'], $d['harga'], $d['stok']);
            if ($newId === false) {
                if ($db->lastErrno === 1062) { // kode barang duplikat
                    jsonResponse(409, ['success' => false, 'message' => 'Kode barang sudah digunakan']);
                }
                jsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan barang']);
            }
            jsonResponse(201, ['success' => true, 'message' => 'Barang berhasil ditambahkan', 'id' => $newId]);
            break;

        case 'PUT':
        case 'PATCH':
            requireLogin();
            requireCsrf();
            requireAdminIfNeeded();
            $id = getValidId();
            $d  = validasiBarang(readJsonBody(), $method === 'PUT');

            $lama = $db->apiGetBarangById($id);
            if ($lama === null) {
                jsonResponse(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
            }
            // PATCH: field yang tidak dikirim memakai nilai lama
            $baru = array_merge($lama, $d);
            if (!$db->apiUpdateBarang($id, $baru['kode'], $baru['nama'], $baru['kategori'], $baru['harga'], $baru['stok'])) {
                if ($db->lastErrno === 1062) {
                    jsonResponse(409, ['success' => false, 'message' => 'Kode barang sudah digunakan']);
                }
                jsonResponse(500, ['success' => false, 'message' => 'Gagal memperbarui barang']);
            }
            jsonResponse(200, ['success' => true, 'message' => 'Barang berhasil diperbarui']);
            break;

        case 'DELETE':
            requireLogin();
            requireCsrf();
            requireAdminIfNeeded();
            if ($db->apiDeleteBarang(getValidId()) === 0) {
                jsonResponse(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
            }
            jsonResponse(200, ['success' => true, 'message' => 'Barang berhasil dihapus']);
            break;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    jsonResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
