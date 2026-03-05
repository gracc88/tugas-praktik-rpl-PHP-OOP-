<?php include 'olah.php'; ?>
<html>
    <head>
        <title>OOP Sederhana</title>
    </head>
    <body>
        <h1>Nama Anda = <?= $a->tampil_nama("nama"); ?></h1>
        <h1>Tanggal Anda = <?= $a->tampil_tanggal("tanggal"); ?></h1>
        <h1>Hobi Anda = <?= $a->tampil_hobi("hobi") ?></h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan Nama</label>
            <input type="text" name="nama">
            <br>
            <label>Masukkan Tanggal Lahir</label>
            <input type="date" name="tanggal">
            <br>
            <label>Masukkan Hobi</label>
            <input type="text" name="hobi">
            <br>
            <input type="submit" value="kirim">
        </form>
    </body>
</html>