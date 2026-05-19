<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    // ambil semua data
    public function getMahasiswa($keyword = "") {
        if ($keyword != "") {
            $query = "SELECT * FROM $this->table 
                      WHERE nama LIKE '%$keyword%' 
                      OR nim LIKE '%$keyword%'";
        } else {
            $query = "SELECT * FROM $this->table";
        }

        return $this->conn->query($query);
    }

    // 🔥 TAMBAH DATA
    public function insertMahasiswa($data) {
        $nim = $data['nim'];
        $nama = $data['nama'];
        $jurusan = $data['jurusan'];

        $query = "INSERT INTO $this->table (nim, nama, jurusan) 
                  VALUES ('$nim', '$nama', '$jurusan')";

        return $this->conn->query($query);
    }

    // 🔥 HAPUS DATA
    public function deleteMahasiswa($nim) {
        $query = "DELETE FROM $this->table WHERE nim='$nim'";
        return $this->conn->query($query);
    }

    // 🔥 AMBIL DATA BY ID
    public function getById($nim) {
        $query = "SELECT * FROM $this->table WHERE nim='$nim'";
        return $this->conn->query($query)->fetch_assoc();
    }

    // 🔥 UPDATE DATA
    public function updateMahasiswa($data) {
        $nim = $data['nim'];
        $nama = $data['nama'];
        $jurusan = $data['jurusan'];

        $query = "UPDATE $this->table 
                  SET nama='$nama', jurusan='$jurusan' 
                  WHERE nim='$nim'";

        return $this->conn->query($query);
    }
}
?>