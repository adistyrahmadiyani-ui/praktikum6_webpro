<?php
class kendaraan{
    public $merk;
    public $warna;

    public function tampilkanInfo(){
        return " kendaraan ini adalah $this->merk dengan warna $this->warna.";
    }
}
?>