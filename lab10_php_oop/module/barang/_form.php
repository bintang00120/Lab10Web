<?php
/**
 * Helper form & validasi untuk modul barang.
 * File ini tidak ada di whitelist route sehingga tidak bisa diakses lewat URL.
 */
function kategoriBarang()
{
    return [
        "Elektronik" => "Elektronik",
        "Alat Tulis" => "Alat Tulis",
        "Perabot"    => "Perabot",
        "Lainnya"    => "Lainnya",
    ];
}

function buildBarangForm($submitLabel, array $values, array $errors = [])
{
    $form = new Form("", $submitLabel);
    $form->addField("kode", "Kode Barang", "text", [], ["required" => true, "value" => $values["kode"]]);
    $form->addField("nama", "Nama Barang", "text", [], ["required" => true, "value" => $values["nama"]]);
    $form->addField("kategori", "Kategori", "select", kategoriBarang(), ["required" => true, "value" => $values["kategori"]]);
    $form->addField("harga", "Harga (Rp)", "number", [], ["required" => true, "value" => $values["harga"]]);
    $form->addField("stok", "Stok", "number", [], ["required" => true, "value" => $values["stok"]]);
    $form->setErrors($errors);
    return $form;
}

/** Ambil dan validasi input POST. Mengembalikan [data, errors]. */
function validasiBarang(array $post)
{
    $data = [
        "kode"     => trim($post["kode"] ?? ""),
        "nama"     => trim($post["nama"] ?? ""),
        "kategori" => trim($post["kategori"] ?? ""),
        "harga"    => trim($post["harga"] ?? ""),
        "stok"     => trim($post["stok"] ?? ""),
    ];
    $errors = [];

    if ($data["kode"] === "" || strlen($data["kode"]) > 20) {
        $errors[] = "Kode barang wajib diisi (maksimal 20 karakter).";
    }
    if ($data["nama"] === "" || strlen($data["nama"]) > 100) {
        $errors[] = "Nama barang wajib diisi (maksimal 100 karakter).";
    }
    if (!array_key_exists($data["kategori"], kategoriBarang())) {
        $errors[] = "Kategori tidak valid.";
    }
    if (filter_var($data["harga"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
        $errors[] = "Harga harus berupa bilangan bulat tidak negatif.";
    }
    if (filter_var($data["stok"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
        $errors[] = "Stok harus berupa bilangan bulat tidak negatif.";
    }
    return [$data, $errors];
}
