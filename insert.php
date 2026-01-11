<?php
include("connection.php");


$nama = $_POST["nama"];
$jenis_kelamin = $_POST["jenis_kelamin"];
$alamat = $_POST["alamat"];
$tempat_lahir = $_POST["tempat_lahir"];
$tanggal_lahir = $_POST["tanggal_lahir"];
$nomor_seluler = $_POST["nomor_seluler"];
$status_perkawinan = $_POST["status_perkawinan"];

try {
    $db->query ("INSERT into pegawai(nama, jenis_kelamin, alamat, tempat_lahir, tanggal_lahir, nomor_seluler, status_perkawinan) VALUES ('$nama', '$jenis_kelamin', '$alamat', '$tempat_lahir', '$tanggal_lahir', '$nomor_seluler', '$status_perkawinan')");
    mysqli_query($connection, "INSERT into pegawai(nama, jenis_kelamin, alamat, tempat_lahir, tanggal_lahir, nomor_seluler, status_perkawinan) VALUES ('$nama', '$jenis_kelamin', '$alamat', '$tempat_lahir', '$tanggal_lahir', '$nomor_seluler', '$status_perkawinan')");
    header("Location: list.php");
} catch (Exception $e) {
   echo "Gagal Menyimpan Data : " . $e->getMessage();
}

?>