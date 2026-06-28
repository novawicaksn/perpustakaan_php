<?php

$file = "data/buku.json";

// Ambil data dari JSON
$data = json_decode(file_get_contents($file), true);

// Ambil id dari URL
$id = $_GET['id'];

// Hapus data berdasarkan index
unset($data[$id]);

// Susun ulang index array
$data = array_values($data);

// Simpan kembali ke JSON
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// Kembali ke daftar buku
header("Location: daftar.php");

exit();

?>