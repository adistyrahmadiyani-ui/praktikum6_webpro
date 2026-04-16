<?php
class Mobil {
    public $merk;
    public $warna;

    // Konstruktor: Dijalankan saat objek dibuat
    public function _construct($merk, $warna) {
        $this->merk = $merk;
        $this->warna = $warna;
        echo "Mobil $this->merk dengan warna $this->warna telah dibuat.< br>";

    }

        public function jalankan() {
        echo "Mobil $this->merk sedang berjalan.<br>";
        }

        // Destruktor: Dijalankan saat objek tidak lagi digunakan
        public function destruct() {
        echo "Mobil $this->merk telah dihentikan dan dihapus dari memori. <br>";
        }
}
// Membuat objek Mobil
$mobil1= new Mobil("Toyota", "Merah");
$mobil1->jalankan();

// Objek akan dihapus secara otomatis setelah skrip selesai
?>