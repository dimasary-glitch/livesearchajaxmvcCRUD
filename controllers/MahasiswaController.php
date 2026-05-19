<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Mahasiswa.php";

class MahasiswaController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->model = new Mahasiswa($db);
    }

  
    public function index($keyword = "") {
        return $this->model->getMahasiswa($keyword);
    }

    
    public function store($data) {
        $this->model->insertMahasiswa($data);
        header("Location: ../views/mahasiswa/index.php");
    }

  
    public function delete($nim) {
        $this->model->deleteMahasiswa($nim);
        header("Location: ../views/mahasiswa/index.php");
    }

    public function edit($nim) {
        return $this->model->getById($nim);
    }

    public function update($data) {
        $this->model->updateMahasiswa($data);
        header("Location: ../views/mahasiswa/index.php");
    }
}


$controller = new MahasiswaController();

if (isset($_GET['action'])) {

    $action = $_GET['action'];

    if ($action == "delete") {
        $controller->delete($_GET['nim']);
    }

    if ($action == "store") {
        $controller->store($_POST);
    }

    if ($action == "update") {
        $controller->update($_POST);
    }
}
?>