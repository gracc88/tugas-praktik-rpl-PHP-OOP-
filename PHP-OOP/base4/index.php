<?php

function tambah(){
    $a = isset($_GET['angka1']) ? $_GET['angka1'] : null;
    $b = $_GET['angka2'] ? $_GET['angka2'] : null;
    return $a+$b;
}
function kurang(){
    $a = isset($_GET['angka1']) ? $_GET['angka1'] : null;
    $b = $_GET['angka2'] ? $_GET['angka2'] : null;
    return $a-$b;
}
function kali(){
    $a = isset($_GET['angka1']) ? $_GET['angka1'] : null;
    $b = $_GET['angka2'] ? $_GET['angka2'] : null;
    return $a*$b;
}
function bagi(){
    $a = isset($_GET['angka1']) ? $_GET['angka1'] : null;
    $b = $_GET['angka2'] ? $_GET['angka2'] : null;
    return $a/$b;
}
?>

<html>
    <head>
        <title>Kalkulator</title>
    </head>
    <body>
        <form action="" method="get">
            <div>
                <label>angka pertama</label>
                <input type="number" name="angka1">
            </div>
            <div>
                <label>angka kedua</label>
                <input type="number" name="angka2">
            </div>
            <input type="submit" value="Hasil Pertambahan">
        </form>
        <h1>
           Hasil Tambah = <?= tambah(); ?><br>
           Hasil Kurang = <?= kurang(); ?><br>
           Hasil Kali = <?= kali(); ?><br>
           Hasil Bagi = <?= bagi(); ?>
        </h1>
    </body>
</html>