<?php

function get_data($data){
    if(isset($_GET[$data])){
        return $_GET[$data];
    }
    else
        return "tidak ada data";
}


?>
<html>
    <head>
        <title>Cek nilai USK</title>
    </head>
    <body>
        <h1><?php echo get_data('nama')?></h1>
        <h1><?php
        if(get_data('nilai') >=78){
            echo "anda lulus! nilai = " ,get_data('nilai');
        }else{
            echo "anda tidak lulus! nilai = " ,get_dta('nilai');
        }
        ?></h1>
        <hr>
        <form action="" method="get"> 
        <label>Nama</label>
        <input type="text" name="nama">
        <br>
        <label>Nilai</label>
        <input type="number" name="nilai">
        <br>
        <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>