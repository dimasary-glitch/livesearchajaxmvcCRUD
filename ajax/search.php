<?php
require_once "../controllers/MahasiswaController.php";

$controller = new MahasiswaController();

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";

$data = $controller->index($keyword);

$result = [];

while ($row = $data->fetch_assoc()) {
    $result[] = $row;
}

header('Content-Type: application/json');
echo json_encode($result);