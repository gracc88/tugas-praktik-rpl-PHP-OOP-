<?php

function cek_data($data){
    if (isset($_GET[$data]) && $_GET[$data] !== '') {
        return $_GET[$data];
    }
    return null;
}

$a = cek_data('angka1');
$b = cek_data('angka2');

function hasil($a, $b){
    if (
        isset($_GET['tambah']) ||
        isset($_GET['mines']) ||
        isset($_GET['kali']) ||
        isset($_GET['bagi'])
    ) {

        if ($a === null || $b === null) {
            return "Isi kedua angka terlebih dahulu";
        }

        if (isset($_GET['tambah'])) {
            return $a + $b;
        } elseif (isset($_GET['mines'])) {
            return $a - $b;
        } elseif (isset($_GET['kali'])) {
            return $a * $b;
        } elseif (isset($_GET['bagi'])) {
            if ($b == 0) {
                return "Infinity";
            }
            return $a / $b;
        }
    }

    return "Pilih operasi terlebih dahulu";
}


?>

<html>
    <head>
        <title>Operasi</title>
    </head>
    <body>
        <h2>hasil : <?php echo hasil($a, $b); ?></h2>
        <form action="" method="get">
            <label>Angka 1</label>
            <input type="number" name="angka1"><br>
            <label>Angka 2</label>
            <input type="number" name="angka2"><br>
            <input type="submit" value="Tambah" name="tambah">
            <input type="submit" value="Mines" name="mines">
            <input type="submit" value="Kali" name="kali">
            <input type="submit" value="Bagi" name="bagi">
        </form>
    </body>
</html>

