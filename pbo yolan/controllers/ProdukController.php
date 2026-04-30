<?php
require_once "config/Database.php";
require_once "models/Produk.php";

class ProdukController {
    private $model;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->model = new Produk($db);
    }

    public function index() {
        $data = $this->model->read();
        include "views/list.php";
    }

    public function tambah() {
        if ($_POST) {
            $this->model->nama_jus = $_POST['nama_jus'];
            $this->model->rasa = $_POST['rasa'];
            $this->model->harga = $_POST['harga'];
            $this->model->stok = $_POST['stok'];

            $this->model->create();
            header("Location: index.php");
        }

        include "views/tambah.php";
    }

    public function edit() {
        $this->model->id = $_GET['id'];

        if ($_POST) {
            $this->model->nama_jus = $_POST['nama_jus'];
            $this->model->rasa = $_POST['rasa'];
            $this->model->harga = $_POST['harga'];
            $this->model->stok = $_POST['stok'];

            $this->model->update();
            header("Location: index.php");
        }

        $data = $this->model->getById();
        include "views/edit.php";
    }

    public function hapus() {
        $this->model->id = $_GET['id'];
        $this->model->delete();
        header("Location: index.php");
    }
}
?>