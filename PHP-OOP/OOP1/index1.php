<?php

// OOP
function tampil($a){ //fungsi dan parameter
    return $a;
}
echo tampil("Lorem, ipsum dolor."); //call and arguments
echo "<br>";

class Mobil{
    //variable = properti
    $roda = "micelin";
    //function = methode
    function nama($merk){
        return $merk;
    }
}
 //instansiasi = membuat menjadi lebih mudah diakses
 $car = new Mobil;

//manggil isi dari class
$car->roda; //mengakses property
$car->nama("YangWang"); //mengakses methode
?>