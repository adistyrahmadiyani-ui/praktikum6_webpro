<?php
// 1. Panggil class Produk (OOP)
require_once 'Produk.php';
$objProduk = new Produk();

// 2. Ambil ID dari URL
$id = $_GET['id'] ?? '';

// 3. Ambil data lama untuk ditampilkan di form (Gunakan objek conn dari class Produk)
$query = "SELECT * FROM produk WHERE id = '$id'";
$hasil = $objProduk->conn->query($query);

// Cek apakah data ditemukan
if ($hasil && $hasil->num_rows > 0) {
    $p = $hasil->fetch_assoc();
} else {
    die("Data tidak ditemukan!");
}

// 4. Proses Update jika tombol diklik
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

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

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h2>Edit Data Panen</h2>
    <!-- Gunakan value="<?php echo $p['nama_kolom']; ?>" agar data lama muncul di kotak -->
    <form method="POST">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama" value="<?php echo $p['nama']; ?>" required><br><br>

        <label>Kategori:</label><br>
        <select name="kategori">
            <option value="Bijian" <?php echo ($p['kategori'] == 'Bijian') ? 'selected' : ''; ?>>Bijian</option>
            <option value="Sayuran" <?php echo ($p['kategori'] == 'Sayuran') ? 'selected' : ''; ?>>Sayuran</option>
            <option value="Buah" <?php echo ($p['kategori'] == 'Buah') ? 'selected' : ''; ?>>Buah</option>
        </select><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" value="<?php echo $p['harga']; ?>" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?php echo $p['stok']; ?>" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi"><?php echo $p['deskripsi']; ?></textarea><br><br>

        <button type="submit" name="update">Simpan Perubahan</button>
        <button href="beranda.php">Batal</button>
    </form>
</body>
</html>

