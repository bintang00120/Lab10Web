#!/usr/bin/env python3
"""
Uji otomatis endpoint api/barang-list.php (Praktikum 13, materi AJAX).
Hanya memakai pustaka standar Python 3.

Pemakaian:
    python3 docs/uji_api.py                                   # default http://localhost/lab10_php_oop
    python3 docs/uji_api.py http://localhost/lab10_php_oop    # atau URL dasar lain
    python3 docs/uji_api.py | tee hasil_uji_api.txt           # simpan sebagai bukti

Hasil dicetak sebagai tabel PASS/FAIL. Ini melengkapi (bukan menggantikan)
pengujian di browser: uji tampilan, debounce, dan Network tab tetap dilakukan manual.
"""
import json
import sys
import urllib.error
import urllib.parse
import urllib.request

BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://localhost/lab10_php_oop").rstrip("/")
API = BASE + "/api/barang-list.php"
hasil = []


def ambil(params=None, method="GET", url=API):
    if params is not None:
        url = f"{url}?{urllib.parse.urlencode(params)}"
    req = urllib.request.Request(url, method=method, data=b"" if method != "GET" else None)
    try:
        with urllib.request.urlopen(req, timeout=10) as r:
            status, ctype, body = r.status, r.headers.get("Content-Type", ""), r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        status, ctype, body = e.code, e.headers.get("Content-Type", ""), e.read().decode("utf-8", "replace")
    try:
        data = json.loads(body)
    except ValueError:
        data = None
    return status, ctype, data, body


def cek(kode, skenario, kondisi, catatan=""):
    hasil.append((kode, skenario, "PASS" if kondisi else "FAIL", catatan))


try:
    s, ct, d, raw = ambil({"page": 1})
except Exception as e:  # server mati / URL salah
    print(f"Tidak dapat menghubungi {API}\n{e}")
    sys.exit(1)

ok_dasar = s == 200 and d and d.get("success") is True
cek("API-01", "Halaman pertama: 200, JSON, maks 10 data, per_page=10",
    ok_dasar and "application/json" in ct and len(d["data"]) <= 10
    and d["pagination"]["current_page"] == 1 and d["pagination"]["per_page"] == 10,
    f"HTTP {s}, {ct}")
if not ok_dasar:
    print("Respons dasar gagal; potongan respons mentah:\n", raw[:300])
    sys.exit(1)

total_awal = d["pagination"]["total"]
tp = d["pagination"]["total_pages"]
cek("API-02", "Struktur JSON memuat success, data, pagination",
    {"current_page", "per_page", "total", "total_pages"} <= set(d["pagination"]) and isinstance(d["data"], list),
    f"total={total_awal}, total_pages={tp}")

if tp >= 2:
    s2, _, d2, _ = ambil({"page": 2})
    cek("API-03", "Halaman 2 berbeda dari halaman 1",
        s2 == 200 and d2["pagination"]["current_page"] == 2
        and {x["id"] for x in d2["data"]}.isdisjoint({x["id"] for x in d["data"]}), "")
else:
    cek("API-03", "Halaman 2 berbeda dari halaman 1", False, "data kurang dari 11 baris: jalankan seed_data_uji.sql")

if d["data"]:
    kata = d["data"][0]["nama"].split()[0]
    sk, _, dk, _ = ambil({"q": kata})
    cocok = dk and all(kata.lower() in (x["nama"] + x["kode"] + x["kategori"]).lower() for x in dk["data"])
    cek("API-04", f"Pencarian cocok (q='{kata}')", sk == 200 and dk["pagination"]["total"] >= 1 and cocok,
        f"total={dk['pagination']['total'] if dk else '-'}")

sz, _, dz, _ = ambil({"q": "zzzxqj999tidakada"})
cek("API-05", "Pencarian tidak cocok -> data kosong, total 0",
    sz == 200 and dz["data"] == [] and dz["pagination"]["total"] == 0, "")

se, _, de, _ = ambil({"q": ""})
cek("API-06", "Kata kunci kosong -> semua data kembali", se == 200 and de["pagination"]["total"] == total_awal, "")

sb, _, db, _ = ambil({"page": 99999})
cek("API-07", "Halaman di luar rentang -> dirapikan ke halaman terakhir",
    sb == 200 and db["success"] and db["pagination"]["current_page"] == max(1, tp),
    f"current_page={db['pagination']['current_page'] if db else '-'}")

for nilai in ["abc", "-5", "0", "1.5", ""]:
    sp, _, dp, _ = ambil({"page": nilai})
    cek("API-08", f"page tidak valid ({nilai!r}) -> halaman 1",
        sp == 200 and dp["success"] and dp["pagination"]["current_page"] == 1, "")

for nilai in ["1000", "abc", "-1", "7"]:
    sp, _, dp, _ = ambil({"per_page": nilai})
    cek("API-09", f"per_page tidak valid ({nilai!r}) -> 10 (whitelist)",
        sp == 200 and dp["pagination"]["per_page"] == 10, "")
for nilai in [5, 20]:
    sp, _, dp, _ = ambil({"per_page": nilai})
    cek("API-09", f"per_page={nilai} diterima", sp == 200 and dp["pagination"]["per_page"] == nilai
        and len(dp["data"]) <= nilai, "")

ta, _, da, _ = ambil({"sort": "terbaru"})
tl, _, dl, _ = ambil({"sort": "terlama"})
ids_a = [x["id"] for x in da["data"]]
ids_l = [x["id"] for x in dl["data"]]
cek("API-10", "Urutan terbaru menurun, terlama menaik",
    ids_a == sorted(ids_a, reverse=True) and ids_l == sorted(ids_l), "")
sx, _, dx, _ = ambil({"sort": "id; DROP TABLE barang"})
cek("API-10", "sort tidak valid ditolak whitelist (tetap 200, tanpa error SQL)", sx == 200 and dx["success"], "")

khusus = {
    "persen '%'": "%",
    "garis bawah '_'": "_",
    "pipa '|'": "|",
    "kutip satu": "'",
    "SQL injection": "' OR '1'='1",
    "SQL UNION": "x' UNION SELECT 1,2,3,4,5,6-- ",
    "tag script (XSS)": "<script>alert(1)</script>",
    "unicode": "コーヒー ☕",
    "sangat panjang (500 karakter)": "a" * 500,
}
for nama, q in khusus.items():
    sk, ck, dk, rk = ambil({"q": q})
    aman = sk == 200 and dk and dk["success"] and "application/json" in ck and "SQL" not in rk and "mysqli" not in rk.lower()
    cek("API-11", f"Kata kunci khusus: {nama}", aman, f"HTTP {sk}, total={dk['pagination']['total'] if dk else '-'}")
sw, _, dw, _ = ambil({"q": "%"})
sl, _, dl2, _ = ambil({"q": "' OR '1'='1"})
cek("API-11", "'%' dan injection tidak mengembalikan seluruh data (wildcard di-escape)",
    sw == 200 and dl2["pagination"]["total"] == 0 and (total_awal == 0 or dw["pagination"]["total"] < total_awal), "")

sm, cm, dm, _ = ambil(None, method="POST")
cek("API-12", "Metode POST ditolak: 405 + JSON", sm == 405 and dm and dm.get("success") is False, f"HTTP {sm}")

sn, cn, dn, rn = ambil(None, url=BASE + "/api/endpoint-salah.php")
cek("API-12", "URL salah -> 404 (UI menampilkan 'Data gagal dimuat')", sn == 404, f"HTTP {sn}")

print(f"\nTarget: {API}\n")
print(f"{'ID':8} {'Hasil':5}  Skenario")
print("-" * 90)
for kode, skenario, status, catatan in hasil:
    print(f"{kode:8} {status:5}  {skenario}" + (f"   [{catatan}]" if catatan else ""))
gagal = [h for h in hasil if h[2] == "FAIL"]
print("-" * 90)
print(f"Ringkasan: {len(hasil) - len(gagal)} PASS, {len(gagal)} FAIL dari {len(hasil)} pemeriksaan")
sys.exit(1 if gagal else 0)
