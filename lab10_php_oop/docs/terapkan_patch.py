#!/usr/bin/env python3
"""
Menambahkan route barang/cari ke index.php dan link 'Cari Barang' ke template/sidebar.php.
Aman dijalankan berulang (tidak menggandakan). Jalankan dari folder lab10_php_oop:

    python3 docs/terapkan_patch.py            # route + sidebar
    python3 docs/terapkan_patch.py --cookie   # (opsional) perketat cookie sesi, lihat laporan
"""
import re
import sys

def baca(p):
    with open(p, encoding="utf-8") as f:
        return f.read()

def tulis(p, s):
    with open(p, "w", encoding="utf-8") as f:
        f.write(s)

# --- index.php: tambah route ---
s = baca("index.php")
if '"barang/cari"' in s:
    print("index.php : route barang/cari sudah ada, dilewati")
else:
    m = re.search(r'^([ \t]*)"barang/hapus"[^\n]*\n', s, re.M)
    if not m:
        print('index.php : baris "barang/hapus" tidak ditemukan -> tambahkan manual:\n'
              '    "barang/cari" => __DIR__ . "/module/barang/cari.php",')
    else:
        baris = f'{m.group(1)}"barang/cari"     => __DIR__ . "/module/barang/cari.php",\n'
        s = s[:m.end()] + baris + s[m.end():]
        tulis("index.php", s)
        print("index.php : route barang/cari ditambahkan")

# --- sidebar: tambah link ---
s = baca("template/sidebar.php")
if "barang/cari" in s:
    print("sidebar   : link Cari Barang sudah ada, dilewati")
else:
    def tambah(m):
        indent = m.group(1)
        return m.group(0) + f'{indent}<a href="/lab10_php_oop/barang/cari">Cari Barang</a>\n'
    baru, n = re.subn(r'^([ \t]*)<a href="[^"]*barang/index">[^\n]*\n', tambah, s, flags=re.M)
    if n == 0:
        print("sidebar   : link Data Barang tidak ditemukan -> tambahkan manual link ke /lab10_php_oop/barang/cari")
    else:
        tulis("template/sidebar.php", baru)
        print(f"sidebar   : link Cari Barang ditambahkan ({n} tempat)")

# --- opsional: cookie sesi ---
if "--cookie" in sys.argv:
    s = baca("index.php")
    if "session_set_cookie_params" in s:
        print("index.php : pengaturan cookie sesi sudah ada, dilewati")
    else:
        s = s.replace(
            "session_start();",
            "session_set_cookie_params([\n"
            "    'httponly' => true,    // cookie sesi tidak dapat dibaca JavaScript\n"
            "    'samesite' => 'Lax',   // mengurangi risiko CSRF lintas situs\n"
            "]);\nsession_start();", 1)
        tulis("index.php", s)
        print("index.php : cookie sesi HttpOnly + SameSite=Lax ditambahkan")
