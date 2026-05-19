<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form action="../../controllers/MahasiswaController.php?action=store" method="POST">
    <label>NIM</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jurusan</label><br>
    <input type="text" name="jurusan" required><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>