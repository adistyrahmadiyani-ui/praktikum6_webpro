<?php
class Produk {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "agrilink_db";
    public $conn;

    
    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }


    public function tambahProduk($data, $file) {
        $nama = $data['nama'];
        $kategori = $data['kategori'];
        $harga = $data['harga'];
        $stok = $data['stok'];
        $deskripsi = $data['deskripsi'];

        $uploadDir = 'uploads/';
        $namaFileAsli = $file['name'];
        $tmpName = $file['tmp_name'];
        $imageFileType = strtolower(pathinfo($namaFileAsli, PATHINFO_EXTENSION));

        // Penomoran Otomatis
        $files = glob($uploadDir . "*.*");
        $highestNumber = 0;
        foreach ($files as $f) {
            $filename = pathinfo($f, PATHINFO_FILENAME);
            if (is_numeric($filename) && $filename > $highestNumber) {
                $highestNumber = (int) $filename;
            }
        }
        $newFileName = ($highestNumber + 1) . "." . $imageFileType;
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            $query = "INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar) 
                      VALUES ('$nama', '$kategori', '$harga', '$stok', '$deskripsi', '$newFileName')";
            return $this->conn->query($query);
        }
        return false;
    }

    public function tampilSemua() {
        $query = "SELECT * FROM produk";
        return $this->conn->query($query);
    }
}
?>
