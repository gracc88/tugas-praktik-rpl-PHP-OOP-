<?php

class Kalkulasi {
    function cek_data($data){
        if(isset($_GET[$data]) == true ){
            if($_GET[$data] == NULL){
                return 0;
            }else{
                return $_GET[$data];
            }
        }else{
            return 0;
        }
    }

    function hasil_tambah($x,$y){
        return $this->cek_data($x) + $this->cek_data($y);
    }
    function hasil_kurang($x,$y){
        return $this->cek_data($x) - $this->cek_data($y);
    }
    function hasil_kali($x,$y){
        return $this->cek_data($x) * $this->cek_data($y);
    }
    function hasil_bagi($x,$y){
        if($this->cek_data($y) == 0){
            return "tidak bisa dibagi 0";
        }else{
            return $this->cek_data($x) / $this->cek_data($y);
        }
    }
}

// instansiasi
$hasil = NULL;
$ObjKal = new Kalkulasi;
if($ObjKal->cek_data("dor") == "tambah"){
    $hasil = $ObjKal->hasil_tambah("angka1", "angka2");
}else if($ObjKal->cek_data("dor") == "kurang"){
    $hasil = $ObjKal->hasil_kurang("angka1", "angka2");
}else if($ObjKal->cek_data("dor") == "kali"){
    $hasil = $ObjKal->hasil_kali("angka1", "angka2");
}else if($ObjKal->cek_data("dor") == "bagi"){
    $hasil = $ObjKal->hasil_bagi("angka1", "angka2");
}
?>