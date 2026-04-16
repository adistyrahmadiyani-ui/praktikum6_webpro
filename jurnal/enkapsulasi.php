<?php
class Mobil{
    public $merek;
    private $kecepatanMaksimum;
    protected $jumlahPintu;
    
    public function __construct($merek, $kecepatan, $pintu){
        $this-> merek = $merek;
        $this->kecepatanMaksimum = $kecepatan;
        $this-> merek = $pintu;
    }

    public function getkecepatanMakasimum(){
        return $this->kecepatanMaksimum;
    }
    protected function getjumlahPintu(){
        return $this->jumlahPintu;
    }
}

// Membuat objek Mobil
$mobil1 = new Mobil("Toyota", 180, 4);
echo "Merk Mobil: " . $mobil1->merk . "<br>"; // Bisa diakses karena public
echo "Kecepatan Maksimum: " . $mobil1->getKecepatanMaksimum() . " km/jam<br>";
