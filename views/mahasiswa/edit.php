<?php
require_once "../../controllers/MahasiswaController.php";

$controller = new MahasiswaController();
$data = $controller->edit($_GET['nim']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Mahasiswa</h2>

<form action="../../controllers/MahasiswaController.php?action=update" method="POST">

    <input type="hidden" name="nim" value="<?= $data['nim']; ?>">

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>

    <label>Jurusan</label><br>
    <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" required><br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>