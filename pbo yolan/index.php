<?php
require_once "controllers/ProdukController.php";

$controller = new ProdukController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'tambah':
        $controller->tambah();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'hapus':
        $controller->hapus();
        break;
    default:
        $controller->index();
        break;
}
?>