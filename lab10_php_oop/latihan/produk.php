<?php
// Latihan Pengayaan A - class Produk
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br><br>";
    }
}

$p = new Produk("P001", "Flashdisk 32GB", 85000, 10);
$p->tampilkanInfo();
$p->ubahHarga(90000);
$p->tambahStok(5);
$p->tampilkanInfo();
