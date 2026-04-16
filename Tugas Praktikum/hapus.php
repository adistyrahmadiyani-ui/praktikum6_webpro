<?php
require_once 'Produk.php';
$objProduk = new Produk(); // Membuat objek supaya koneksi $objProduk->conn aktif

// 1. Ambil ID dari URL
$id = $_GET['id'] ?? '';

// 2. Query untuk mengambil data produk berdasarkan ID
// PERBAIKAN BARIS 8: Gunakan satu baris yang benar
$query = "SELECT * FROM produk WHERE id = '$id'";
$hasil = $objProduk->conn->query($query);
$p = $hasil->fetch_assoc(); // Mengambil data hasil query

// 3. Jika ID tidak ditemukan, stop proses
if (!$p) {
    die("Data tidak ditemukan di database!");
}

// 4. Proses Update jika tombol simpan diklik
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // Update data (Gunakan objek conn)
    $sql = "UPDATE produk SET 
            nama = '$nama', 
            kategori = '$kategori', 
            harga = '$harga', 
            stok = '$stok', 
            deskripsi = '$deskripsi' 
            WHERE id = '$id'";

    if ($objProduk->conn->query($sql)) {
        header("Location: beranda.php");
        exit;
    } else {
        echo "Gagal Update: " . $objProduk->conn->error;
    }
}
?>
