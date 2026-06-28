<?php

$file = "data/buku.json";
$data = json_decode(file_get_contents($file), true);

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>✏️ Ubah Data Buku</h1>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Judul Buku</label><br>
        <input type="text" name="judul" value="<?= $data[$id]['judul'] ?>" required><br><br>

        <label>Penulis</label><br>
        <input type="text" name="penulis" value="<?= $data[$id]['penulis'] ?>" required><br><br>

        <label>Tahun Terbit</label><br>
        <input type="number" name="tahun" value="<?= $data[$id]['tahun'] ?>" required><br><br>

        <button type="submit">💾 Update</button>

        <a href="daftar.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>