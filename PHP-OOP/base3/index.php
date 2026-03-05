<!-- Lempar Data -->
<!-- Cara lempar data ada dua-->
<!-- 1. Post (invicible, dilempar ke viewport)-->
<!-- 2. Get (visible, dilempar ke url)-->

<?php

// Super global variabel

// method super global ['name input']

echo tampil();
function tampil(){
    //isset = apakah sudah ada
    //jika data sudah ter-set maka keluar hasilnya
    //jika datanya null (tidak ada) maka kosongkan
    $data = isset($_GET['woi']) ? $_GET['woi'] : null;
    return $data;
}

?>


<html>
    <head>
        <title>Lempar data episode 1</title>
    </head>
    <body>
        <form action="" method="get">
            <label>Nama Panggilan: </label>
            <input type="text" name="woi">
            <input type="submit" value="Tampilkan Nama">        
        </form>
    </body>
</html>