<?php
class Produk {
    private $conn;
    private $table = "jus";

    public $id;
    public $nama_jus;
    public $rasa;
    public $harga;
    public $stok;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " 
            SET nama_jus=?, rasa=?, harga=?, stok=?");

        return $stmt->execute([
            $this->nama_jus,
            $this->rasa,
            $this->harga,
            $this->stok
        ]);
    }

    public function getById() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id=?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " 
            SET nama_jus=?, rasa=?, harga=?, stok=? WHERE id=?");

        return $stmt->execute([
            $this->nama_jus,
            $this->rasa,
            $this->harga,
            $this->stok,
            $this->id
        ]);
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id=?");
        return $stmt->execute([$this->id]);
    }
}
?>