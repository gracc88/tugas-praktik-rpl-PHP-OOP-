<?php
$koneksi = mysqli_connect(
    hostname: "localhost",
    username: "root",
    password: " ",
    database: "xii_pplg1"
);
echo var_dump(value: $koneksi);
?>

<html>
    <head>
        <title>Mengambil data dari database</title>
    </head>
    <body>
        <h1>Koneksi</h1>
        <br>
        <hr>
    </body>
</html>