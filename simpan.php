<?php

$file = "data/buku.json";

$data = json_decode(file_get_contents($file), true);

$data[] = [
    "judul" => $_POST["judul"],
    "penulis" => $_POST["penulis"],
    "tahun" => $_POST["tahun"]
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

header("Location: daftar.php");

?>