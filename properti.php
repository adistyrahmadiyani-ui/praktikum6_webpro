<?php
class mobil{
     public $warna; //properti warna
    private $merek; //properti merk (hanya bisa diakses dalam class)
    protected $ukuran; //properti ukutan (bisa diakses oleh class turunan)

//konstruktor untuk menginisialisasi properti 
    public function __construct($warna, $merek, $ukuran){
        $this->warna = $warna;
        $this->merek = $merek;
        $this->ukuran = $ukuran;
    }
    //Method untuk menampilkan properti 
    public function getMerek(){
        return $this-> merek;

    }
}

// membuat objek dari class mobil 
$mobilBaru = new mobil("merah","Toyota","sedang");

//Mengakses properti public
 echo "warna mobil: " . $mobilBaru-> warna;


?>