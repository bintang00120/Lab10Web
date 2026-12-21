<?php
/**
 * Endpoint JSON: daftar barang dengan pencarian + pagination (Praktikum 13).
 *
 * GET /api/barang-list.php?q=kata&page=1&per_page=10&sort=terbaru
 *   q        : kata kunci (dicari pada nama, kode, kategori), maks 100 karakter
 *   page     : nomor halaman (default 1; nilai tidak valid -> 1; di luar rentang -> halaman terakhir)
 *   per_page : 5 | 10 | 20 (whitelist, default 10)
 *   sort     : terbaru | terlama (whitelist, default terbaru)
 *
 * Catatan akses: daftar barang pada aplikasi ini bersifat publik (route barang/index
 * tidak diproteksi), sehingga endpoint ini juga publik dan hanya membaca data.
 * Jika ingin dibatasi, tambahkan sebelum query:
 *     session_start(); require_once __DIR__ . '/../class/Auth.php';
 *     if (!Auth::check()) { kirim(401, ['success'=>false,'message'=>'Silakan login.']); }
 */
ob_start(); // tangkap output liar (warning/spasi) agar JSON tetap valid

require_once __DIR__ . '/../class/Database.php';

/** Kirim respons JSON dengan status HTTP yang konsisten lalu berhenti. */
function kirim($status, array $payload)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Turunan Database agar koneksi (properti protected) dapat dipakai. */
class BarangPager extends Database
{
    public function cari($keyword, $page, $perPage, $arah)
    {
        // Escape karakter khusus LIKE agar "%" dan "_" dicari sebagai teks biasa.
        $like  = '%' . str_replace(['|', '%', '_'], ['||', '|%', '|_'], $keyword) . '%';
        $where = "(nama LIKE ? ESCAPE '|' OR kode LIKE ? ESCAPE '|' OR kategori LIKE ? ESCAPE '|')";

        // 1) Hitung seluruh data yang cocok.
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM barang WHERE $where");
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        // 2) Hitung halaman; halaman di luar rentang dirapikan ke halaman terakhir.
        $totalPages = (int) ceil($total / $perPage);
        $page       = max(1, min($page, max(1, $totalPages)));
        $offset     = ($page - 1) * $perPage;

        // 3) Ambil data satu halaman. $arah hanya bernilai ASC/DESC (hasil whitelist).
        $sql = "SELECT id, kode, nama, kategori, harga, stok
                FROM barang WHERE $where
                ORDER BY id $arah LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $like, $like, $like, $perPage, $offset);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return [
            'data'       => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page'     => $perPage,
                'total'        => $total,
                'total_pages'  => $totalPages,
            ],
        ];
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    kirim(405, ['success' => false, 'message' => 'Metode tidak diizinkan.']);
}

try {
    // ---- Validasi parameter (jangan percaya nilai dari browser) ----
    $keyword = trim((string) ($_GET['q'] ?? ''));
    // Batasi 100 karakter (mbstring bila tersedia, jika tidak pakai substr).
    $keyword = function_exists('mb_substr')
        ? mb_substr($keyword, 0, 100, 'UTF-8')
        : substr($keyword, 0, 100);

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page !== false && $page !== null && $page > 0) ? $page : 1;

    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    $perPage = in_array($perPage, [5, 10, 20], true) ? $perPage : 10;

    $arah = (($_GET['sort'] ?? '') === 'terlama') ? 'ASC' : 'DESC';

    $db     = new BarangPager();
    $hasil  = $db->cari($keyword, $page, $perPage, $arah);
    $db->close();

    kirim(200, ['success' => true] + $hasil);
} catch (Throwable $e) {
    error_log($e->getMessage()); // detail hanya di log server
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
