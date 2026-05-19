<?php
require_once __DIR__ . "/../config/Database.php";

// koneksi database
$db = new Database();
$conn = $db->connect();

// ambil nim dari URL
if (isset($_GET['nim'])) {

    $nim = $_GET['nim'];

    // hapus data
    $query = "DELETE FROM mahasiswa WHERE nim='$nim'";
    $conn->query($query);

    // redirect kembali ke halaman utama
    header("Location: ../views/mahasiswa/index.php");
    exit;
} else {
    echo "NIM tidak ditemukan!";
}
?>