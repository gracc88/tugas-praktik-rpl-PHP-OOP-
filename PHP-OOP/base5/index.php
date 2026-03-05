<?php

// function with params
function lulus(){
    $namaku = "Gracia";
    echo $namaku, " LULUS CUMLAUDE";
}
lulus();

// implementations
function tambah($a,$b){ //$nilai = params
    $rumus = $a + $b;
    return "hasilnya = ",$rumus;
}
//tambah(40); //arguments

?>

<html>
    <head>
        <title>Kalkulator with params and arguments</title>
    </head>
    <body>
        <form action="" method="get">
            <label>Angka 1</label>
            <input type="number" name ="angka1">
            <label>Angka 2</label>
            <input type="number" name ="angka2">
            <input type="submit" value="(+)Tambah">
        </form>
        <div>
            <h1>Hasil Pertambahan</h1>
            <h2>
                <?= tambah(
                    $_GET['angka1'],
                    $_GET['angka2']
                ); ?>
            </h2>
        </div>
    </body>
</html>