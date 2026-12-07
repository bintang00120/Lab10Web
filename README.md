# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Bintang Panjaitan |
| **NIM** | 312310699 |
| **Mata Kuliah** | Pemrograman Web |
| **Kampus** | Fakultas Teknik, Universitas Pelita Bangsa |
| **Praktikum** | 10 — Class, Object, Class Library (Form, Database), Routing |

## 1. Deskripsi Project

Project ini menerapkan konsep **Object-Oriented Programming (OOP)** pada PHP dan menyusun aplikasi CRUD **Data Barang** (hasil pengembangan dari praktikum sebelumnya) menjadi **aplikasi modular**:

- **Class library** `Form` (pembuat form dinamis) dan `Database` (koneksi + operasi data MySQLi dengan *prepared statement*).
- **Front controller** `index.php` dengan **routing whitelist** dan halaman **404**.
- **Template** bersama (`header`, `sidebar`, `footer`) dan **module** per fitur (`module/barang`).
- **URL rewrite** melalui `.htaccess` sehingga URL tidak perlu memuat `index.php`.

## 2. Kebutuhan Perangkat

- PHP 7.4+ (disarankan 8.x) dengan ekstensi `mysqli` dan `mysqlnd`
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP / Laragon)
- MySQL / MariaDB
- Browser dan Visual Studio Code
- Git

## 3. Instalasi

1. Clone repository ini, lalu letakkan folder `lab10_php_oop` pada docroot web server:
   - XAMPP: `C:\xampp\htdocs\lab10_php_oop` (atau `/Applications/XAMPP/htdocs/` di macOS)
   - Laragon: `C:\laragon\www\lab10_php_oop`
2. Jalankan Apache dan MySQL.
3. Buat database (lihat bagian 4).
4. Buka `http://localhost/lab10_php_oop/`.

## 4. Konfigurasi Database

1. Buka phpMyAdmin, lalu impor file `lab10_php_oop/database.sql` (membuat database `latihan_oop`, tabel `users` dan `barang`, serta 3 data contoh).
2. Sesuaikan `lab10_php_oop/config.php` bila konfigurasi lokal berbeda:

```php
define("BASE_URL", "/lab10_php_oop");   // sesuaikan dengan nama folder project

$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

3. Jika nama folder project berbeda, ubah juga `RewriteBase` pada `.htaccess`.

> Kredensial database produksi tidak boleh diunggah ke repository publik.

## 5. Struktur Folder

```
Lab10Web/
├── README.md
├── docs/screenshots/            # screenshot laporan
└── lab10_php_oop/
    ├── .htaccess                # URL rewrite
    ├── config.php               # BASE_URL + konfigurasi database
    ├── database.sql             # skema dan data contoh
    ├── index.php                # front controller + router (whitelist)
    ├── assets/style.css
    ├── class/
    │   ├── Form.php             # class library Form
    │   └── Database.php         # class library Database
    ├── module/
    │   └── barang/
    │       ├── _form.php        # helper form + validasi (tidak masuk route)
    │       ├── index.php        # daftar barang
    │       ├── tambah.php       # tambah barang
    │       ├── ubah.php         # ubah barang
    │       └── hapus.php        # hapus barang (POST)
    ├── template/
    │   ├── header.php
    │   ├── sidebar.php
    │   └── footer.php
    └── latihan/                 # latihan modul
        ├── mobil.php            # class Mobil
        ├── mahasiswa.php        # Latihan 1
        ├── form_input.php       # Latihan 2 (Form dinamis)
        ├── test_db.php          # Latihan 3 (Database)
        ├── user.php             # integrasi Form + Database
        └── produk.php           # Pengayaan A
```

## 6. Daftar Route

| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | — | Diarahkan ke `barang/index` |
| `/lab10_php_oop/barang/index` | `module/barang/index.php` | Daftar barang |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form tambah barang |
| `/lab10_php_oop/barang/ubah?id=1` | `module/barang/ubah.php` | Form ubah barang |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | Hapus barang (hanya POST) |
| URL lain (mis. `/admin/rahasia`) | — | Halaman **404** |

Halaman latihan diakses langsung, mis. `http://localhost/lab10_php_oop/latihan/mobil.php`.

## 7. Langkah Praktikum dan Screenshot

> Simpan screenshot ke `docs/screenshots/` dengan nama berikut.

### 7.1 Class dan Object — class `Mobil`
Membuat class `Mobil` (property `private`, constructor, `gantiWarna()`, `tampilkanInfo()`), lalu dua object `$mobilA` dan `$mobilB` yang bersifat independen. File: `latihan/mobil.php`.

![Class Mobil](docs/screenshots/01-class-mobil.png)

Latihan 1 (`latihan/mahasiswa.php`): tiga object `Mahasiswa`; mengubah program studi satu object tidak memengaruhi object lain.

![Latihan 1](docs/screenshots/02-latihan-mahasiswa.png)

### 7.2 Class Form
`class/Form.php` menyimpan definisi field melalui `addField()` dan menampilkannya melalui `displayForm()`. Mendukung `text`, `password`, `textarea`, `select`, `radio`, `checkbox`, serta pengembangan Latihan 2: `date`, `number`, `email`, atribut `required`, nilai default, dan pesan error. Semua nilai di-*escape* dengan `htmlspecialchars`.

![Class Form](docs/screenshots/03-class-form.png)

### 7.3 Penggunaan Form
`latihan/form_input.php` menguji semua jenis input dan halaman penerima POST yang menampilkan kembali data dengan escaping HTML (termasuk checkbox multi-nilai).

![Penggunaan Form](docs/screenshots/04-penggunaan-form.png)

### 7.4 Koneksi dan Class Database
`class/Database.php` membaca `config.php`, membuat koneksi MySQLi, dan menyediakan method `query()`, `getAll*`, `insert*`, `update*`, `delete*`. Operasi yang menerima input memakai *prepared statement*. Uji koneksi: `latihan/test_db.php`.

![Koneksi Database](docs/screenshots/05-koneksi-database.png)

### 7.5 Struktur Direktori dan Template

![Struktur Direktori](docs/screenshots/06-struktur-direktori.png)

Template `header.php`, `sidebar.php`, dan `footer.php` dipakai bersama oleh semua halaman modul.

![Template](docs/screenshots/07-template.png)

### 7.6 Routing
`index.php` membaca `PATH_INFO`, memecahnya menjadi segmen modul dan halaman, lalu mencocokkannya dengan **whitelist** `$routes`. Route yang tidak terdaftar menghasilkan HTTP 404. `.htaccess` meneruskan semua URL yang bukan file/direktori ke `index.php`.

![Routing](docs/screenshots/08-routing.png)

![Halaman 404](docs/screenshots/09-halaman-404.png)

### 7.7 Hasil Pengujian CRUD

| No | Pengujian | Hasil yang diharapkan | Screenshot |
|---|---|---|---|
| 1 | Buka `/barang/index` | Daftar barang tampil | `10-crud-index.png` |
| 2 | Tambah barang valid | Data tersimpan, muncul pesan sukses | `11-crud-tambah.png` |
| 3 | Tambah dengan kode duplikat / input kosong | Pesan error, data input tidak hilang | `12-crud-validasi.png` |
| 4 | Ubah barang | Data berubah, pesan sukses | `13-crud-ubah.png` |
| 5 | Hapus barang | Data terhapus setelah konfirmasi | `14-crud-hapus.png` |
| 6 | Input dengan tanda kutip (`O'Reilly "Test"`) | Tersimpan aman (prepared statement) | `15-crud-kutip.png` |
| 7 | Akses `/admin/rahasia` | Halaman 404 | `09-halaman-404.png` |

![CRUD index](docs/screenshots/10-crud-index.png)
![CRUD tambah](docs/screenshots/11-crud-tambah.png)
![CRUD validasi](docs/screenshots/12-crud-validasi.png)
![CRUD ubah](docs/screenshots/13-crud-ubah.png)
![CRUD hapus](docs/screenshots/14-crud-hapus.png)
![CRUD tanda kutip](docs/screenshots/15-crud-kutip.png)

## 8. Langkah Pengujian

1. Impor `database.sql`, pastikan Apache dan MySQL aktif.
2. Buka `http://localhost/lab10_php_oop/latihan/mobil.php` dan `mahasiswa.php`: object tampil dan independen.
3. Buka `latihan/form_input.php`: kirim form, cek data tampil kembali dan checkbox mengirim beberapa nilai.
4. Buka `latihan/test_db.php`: muncul "Koneksi database berhasil."
5. Buka `/lab10_php_oop/barang/index`, `/barang/tambah`, `/barang/ubah?id=1`: halaman tampil dalam template.
6. Uji tambah, ubah, hapus (tabel pada 7.7).
7. Buka `/lab10_php_oop/admin/rahasia`: harus tampil 404.

## 9. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| Halaman 404 / URL tidak terbaca | `mod_rewrite` belum aktif atau `RewriteBase` tidak sesuai nama folder | Aktifkan `mod_rewrite`, set `AllowOverride All`, sesuaikan `RewriteBase` dan `BASE_URL` |
| `Class not found` | Path file class salah / belum dimuat | Gunakan `require_once __DIR__ . '/class/...'` |
| `Cannot redeclare class` | Class dimuat lebih dari sekali | Gunakan `require_once` |
| Koneksi database gagal | Konfigurasi salah atau MySQL belum berjalan | Periksa `config.php` dan nyalakan service MySQL |
| `headers already sent` saat redirect | Template sudah mengirim output sebelum `header()` | Gunakan `ob_start()` di `index.php` dan fungsi `redirect()` |
| CSS tidak tampil | Path aset relatif salah pada URL bersarang | Gunakan `BASE_URL` pada path aset |
| Input berisi tanda kutip berbahaya | SQL digabung langsung dengan input | Gunakan *prepared statement* (`bind_param`) |

## 10. Jawaban Pertanyaan Pemahaman

1. **Class vs object** — Class adalah cetak biru; object adalah instance hasil `new`. Contoh: `Mobil` (class), `$mobilA = new Mobil()` (object).
2. **Constructor** — `__construct()` menginisialisasi property dan otomatis dijalankan saat object dibuat dengan `new`.
3. **Visibility** — `public`: dapat diakses dari mana saja; `private`: hanya dari class yang mendeklarasikannya; `protected`: dari class itu dan turunannya.
4. **`$this`** — Referensi ke object yang sedang menjalankan method, dipakai mengakses property/method miliknya (`$this->warna`).
5. **Class library tidak menghasilkan halaman** — File class hanya berisi deklarasi; output baru muncul ketika object dibuat dan method dipanggil.
6. **Alur class Form** — `require_once` file class → `new Form(action, submit)` → `addField()` per field → `displayForm()` mencetak HTML form.
7. **Tanggung jawab Database** — Mengelola koneksi dan operasi data (query, insert, update, delete, read).
8. **Konfigurasi dipisah** — Agar mudah diganti per lingkungan tanpa mengubah class, dan kredensial tidak tersebar di kode.
9. **Module vs template** — Module berisi halaman/fitur (logika dan konten); template berisi layout bersama (header, sidebar, footer).
10. **Front controller** — `index.php` menjadi pintu masuk tunggal: memuat library, menentukan route, memasang template, dan memanggil modul.
11. **`.htaccess`** — Jika request bukan file/direktori yang ada, `RewriteRule` meneruskannya ke `index.php/<path>`.
12. **Whitelist route** — Mencegah pemanggilan file sembarang dari input URL (path traversal / file inclusion).
13. **SQL injection** — Input yang digabung ke SQL dapat mengubah makna query. Prepared statement memisahkan SQL dan data sehingga input diperlakukan sebagai nilai, bukan perintah.
14. **Alur request** — Browser → Apache + `.htaccess` → `index.php` (router) → muat class library → pilih route → `header.php` → modul (memakai Form/Database) → `footer.php` → respons HTML.

## 11. Pengumpulan

1. Repository: `Lab10Web`
2. Commit hasil pekerjaan, lalu kirim URL repository melalui e-learning eCampus.
# Lab10Web
# Lab11Web
