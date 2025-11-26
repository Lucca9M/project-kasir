<?php
class Produk {
    private $conn;
    private $table_name = "produk";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT p.*, k.nama_kategori FROM " . $this->table_name . " p 
                  LEFT JOIN kategori k ON p.kategori_id = k.id 
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET kode_produk=:kode, nama_produk=:nama, harga=:harga, stok=:stok, kategori_id=:kategori";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":kode", $data['kode']);
        $stmt->bindParam(":nama", $data['nama']);
        $stmt->bindParam(":harga", $data['harga']);
        $stmt->bindParam(":stok", $data['stok']);
        $stmt->bindParam(":kategori", $data['kategori']);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
