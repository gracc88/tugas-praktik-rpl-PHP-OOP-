<?php

class Ambil{

    //Methods
    function cek_data($data){
        if (isset($_GET[$data]) && $_GET[$data] !== '') {
            return $_GET[$data];
        }
        return null;
    }   

    function tampil_nama($nama){
        // $this = merefer methods utama di dalam class yang sama
        return $this->cek_data($nama);
    }

    function tampil_tanggal($tanggal){
        return $this->cek_data($tanggal);
    }
    function tampil_hobi($hobi){
        return $this->cek_data($hobi);
    }
}

//instansiasi
$a = new  Ambil;


?>