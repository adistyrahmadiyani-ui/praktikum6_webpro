<?php
require_once 'Database.php';

class Produk extends Database {
    
    // Fungsi tunggal untuk menyimpan data dan upload file
    public function simpanData($nama, $deskripsi, $file) {
        $targetDir = "uploads/";
        $fileName = basename($file["name"]);
        $targetFilePath = $targetDir . $fileName;

        // Proses Upload File
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            // Proses Insert ke Database (Create)
            $query = "INSERT INTO produk (nama_produk, deskripsi, gambar) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sss", $nama, $deskripsi, $fileName);
            
            return $stmt->execute();
        }
        return false;
    }

    public function tampilData() {
        $query = "SELECT * FROM produk";
        return $this->conn->query($query);
    }
    
}
?>
