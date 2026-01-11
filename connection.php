<?php 

try {
    // $connection = mysqli_connect("localhost","root","","infra");
    // echo "Database Berhasil Terhubung";

    $db = new PDO("mysql:host=localhost;dbname=infra","root","");
    echo "database Berhasil Terhubung";
} catch (Exception $e) {
    echo "Database Gagal : " .$e->getMessage();
}
?>