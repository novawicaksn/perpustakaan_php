<?php

$file = "data/buku.json";

$data = file_get_contents($file);

$buku = json_decode($data, true);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Daftar Buku</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <h1>📚 DAFTAR BUKU</h1>

    <a href="index.php" class="btn">🏠 Menu Utama</a>

    <a href="tambah.php" class="btn tambah">➕ Tambah Buku</a>

    <br><br>

    <table>

        <tr>

            <th>No</th>

            <th>Judul</th>

            <th>Penulis</th>

            <th>Tahun</th>

            <th>Aksi</th>

        </tr>

        <?php

        $no = 1;

        foreach($buku as $row){

        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $row['judul'] ?></td>

            <td><?= $row['penulis'] ?></td>

            <td><?= $row['tahun'] ?></td>

            <td>

                <a class="edit" href="ubah.php?id=<?= $no-2 ?>">Edit</a>

                <a class="hapus"
                href="hapus.php?id=<?= $no-2 ?>"
                onclick="return confirm('Yakin ingin menghapus?')">

                Hapus

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>

</html>