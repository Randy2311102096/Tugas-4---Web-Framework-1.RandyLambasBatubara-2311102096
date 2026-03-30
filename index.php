<?php
require_once 'Lat1Controller.php';

$controller = new Lat1Controller();

// Mengambil parameter dari URL, misal: index.php?page=lat1
$page = isset($_GET['page']) ? $_GET['page'] : 'index';

if ($page == 'lat1') {
    $controller->index();
} elseif ($page == 'lat1/m2') {
    $controller->method2();
} else {
    echo "Halaman tidak ditemukan. Gunakan ?page=lat1 atau ?page=lat1/m2";
}