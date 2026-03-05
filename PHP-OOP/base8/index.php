<?php
// function pass test
function pass_test(){
    
}
// function handle isset
function cek_data($data){
    if(isset($_GET[$data])){
        echo $_GET[$data];
    }else{
        echo "data belum diinput";
    }
}
?>
<html>
    <head>
        <title>LSP Pass Test</title>
    </head>
    <body>
        <h1><?php echo cek_data('nama'); ?></h1>
        <h1><?php echo cek_data('nilai'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Nama Peserta</label>
            <input type="text" name="nama">
            <label>Nilai LSP</label>
            <input type="number" name="nilai">
            <input type="submit" value="Cek">
        </form>
    </body>
</html>