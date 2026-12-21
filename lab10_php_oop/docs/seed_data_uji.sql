-- DATA UJI untuk pagination/performa (500 baris). Jalankan di phpMyAdmin pada database aplikasi.
-- Semua kode berawalan TST agar mudah dibersihkan. Sesuaikan jika kolom kategori bertipe ENUM.
INSERT INTO barang (kode, nama, kategori, harga, stok)
SELECT CONCAT('TST', LPAD(n, 4, '0')),
       CONCAT('Barang Uji ', n),
       ELT(1 + MOD(n, 3), 'Elektronik', 'Alat Tulis', 'Perabot'),
       1000 * (1 + MOD(n, 50)),
       MOD(n, 100)
FROM (
    SELECT a.d + 10 * b.d + 100 * c.d + 1 AS n
    FROM (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a,
         (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b,
         (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4) c
) t;

-- Cek jumlahnya:
-- SELECT COUNT(*) FROM barang WHERE kode LIKE 'TST%';

-- PEMBERSIHAN setelah pengujian selesai:
-- DELETE FROM barang WHERE kode LIKE 'TST%';
