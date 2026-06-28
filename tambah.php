<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>➕ Tambah Buku</h1>

    <form action="simpan.php" method="POST">

        <label>Judul Buku</label><br>
        <input type="text" name="judul" required><br><br>

        <label>Penulis</label><br>
        <input type="text" name="penulis" required><br><br>

        <label>Tahun Terbit</label><br>
        <input type="number" name="tahun" required><br><br>

        <button type="submit">💾 Simpan</button>

        <a href="daftar.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>