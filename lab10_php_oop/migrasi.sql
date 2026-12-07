-- Jalankan di phpMyAdmin (database yang dipakai Praktikum 10)
-- Untuk tabel users yang MASIH KOSONG:
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user',
  ADD UNIQUE KEY uq_users_email (email);

-- Jika tabel sudah berisi data, pakai langkah bertahap:
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL,
--                   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- (isi hash akun lama lewat registrasi ulang / script, lalu:)
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Menjadikan akun uji sebagai admin (setelah registrasi lewat form):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
