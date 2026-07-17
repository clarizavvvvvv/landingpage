<?php
class SiswaModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT id, nis, nama, kelas FROM siswa ORDER BY id ASC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage());
            return false;
        }
    }
    
    public function getById($id) {
        $query = "SELECT id, nis, nama, kelas FROM siswa WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }
    
    public function insert($data) {
        $query = "INSERT INTO siswa (nis, nama, kelas) VALUES (:nis, :nama, :kelas)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nis', $data['nis']);
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':kelas', $data['kelas']);
        return $stmt->execute();
    }
}
?>