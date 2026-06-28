<?php

$file = "data/buku.json";

$data = file_get_contents($file);

$buku = json_decode($data, true);

$hasil = [];

if(isset($_GET['cari'])){

    $keyword = strtolower($_GET['cari']);

    foreach($buku as $row){

        if(strpos(strtolower($row['judul']), $keyword) !== false){

            $hasil[] = $row;

        }

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Cari Buku</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h1>🔍 Cari Buku</h1>

<a href="index.php" class="btn">🏠 Menu Utama</a>

<br><br>

<form method="GET">

    <input
        type="text"
        name="cari"
        placeholder="Masukkan Judul Buku..."
        required>

    <button type="submit" class="btn tambah">

        Cari

    </button>

</form>

<br>

<?php

if(isset($_GET['cari'])){

?>

<table>

<tr>

<th>No</th>

<th>Judul</th>

<th>Penulis</th>

<th>Tahun</th>

</tr>

<?php

if(count($hasil)>0){

    $no=1;

    foreach($hasil as $row){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['judul'] ?></td>

<td><?= $row['penulis'] ?></td>

<td><?= $row['tahun'] ?></td>

</tr>

<?php

    }

}else{

?>

<tr>

<td colspan="4">

Buku tidak ditemukan.

</td>

</tr>

<?php

}

?>

</table>

<?php } ?>

</div>

</body>

</html>