<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$m1 = new Mahasiswa("312310001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("312310002", "Budi", "Teknik Industri");
$m3 = new Mahasiswa("312310003", "Citra", "Teknik Elektro");

echo "<h3>Sebelum perubahan</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

$m2->ubahProgramStudi("Teknik Mesin");

echo "<h3>Setelah program studi Budi diubah (object lain tidak berubah)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
