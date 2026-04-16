<?php
require_once 'Produk.php';
$objProduk = new Produk(); // Membuat Object (Modul Hal 4)

// Logika Tambah Data (Satu tombol "Posting/Simpan")
if (isset($_POST['tambah'])) {
    if ($objProduk->tambahProduk($_POST, $_FILES['gambar'])) {
        header("Location: beranda.php");
        exit;
    } else {
        echo "Gagal menyimpan data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Agrilink ID - OOP</title>
    <link rel="stylesheet" href="style1.css">
    <style>.modal:target { opacity: 1; visibility: visible; }</style>
</head>
<body>

<nav>
    <div class="navbar">
        <h2 class="logo"><a href="#">🌿 Agrilink ID</a></h2>
        <ul>
            <li><a class="active">Marketplace</a></li>
            <li><a href="#">Edukasi</a></li>
            <li><a href="#uploadModal" class="btn-sell">+ Jual Panen</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <!-- MODAL -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <a href="#" class="close-btn">&times;</a>
            <form method="POST" enctype="multipart/form-data" action="beranda.php">
                <div class="form-group">
                    <label>Upload Hasil Panen</label>
                    <input type="file" name="gambar" required>
                </div>
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option>Bijian</option>
                        <option>Sayuran</option>
                        <option>Buah</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi"></textarea>
                </div>
                <button type="submit" name="tambah" class="submit-btn">Posting</button>
            </form>
        </div>
    </div>

    <!-- PRODUK GRID -->
    <div class="product-grid">
    <?php
    $data = $objProduk->tampilSemua(); // Memanggil Method Object
    if ($data && $data->num_rows > 0) {
        while ($p = $data->fetch_assoc()) {
    ?>
        <div class="card">
            <div class="card-body">
                <img src="uploads/<?= $p['gambar']; ?>" class="card-img" style="width:100%; height:150px; object-fit:cover;">
                <span class="category-tag"><?= $p['kategori']; ?></span>
                <h3 class="card-title"><?= $p['nama']; ?></h3>
                <p class="card-price">Rp <?= number_format($p['harga']); ?>/kg</p>
                <p class="card-stock">Stok: <?= $p['stok']; ?> kg</p>
                <p style="font-size:13px; color:#555;"><?= $p['deskripsi']; ?></p>
                <br>
         
                <br>
                <!-- Pastikan penulisan href dan onclick seperti ini -->
                 <a href="edit.php?id=<?php echo $p['ID']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?php echo $p['ID']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>


            </div>
        </div>
    <?php
        }
    } else {
        echo "<p style='color:white;'>Belum ada produk</p>";
    }
    ?>
    </div>
</div>
</body>
</html>
