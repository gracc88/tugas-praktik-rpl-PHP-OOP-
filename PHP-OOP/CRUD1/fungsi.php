<?php

class Fungsi{   
    function Db(){
        $connect = mysqli_connecet(
            'localhost',
            'root',
            'root', //xampp or laragon
            'negara'
        );
    function tampil(){
        $query = "SELECT * FROM asia";
        $data = mysqli_query($this->Db(), $query);
        return $data;
    }
        // memastikan bahwa tidak ada error
        if($connect->connect_error == 1){
            return $connect->connect_error;
        }else{
            return $connect;
        }
    }
}

?>
