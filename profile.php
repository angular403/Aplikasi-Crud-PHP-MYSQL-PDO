<?php
include("connection.php");

$id = $_GET["id"];
// $query = mysqli_query($connection, "SELECT * FROM pegawai where id = $id");
$query = $db->query("SELECT * FROM pegawai where id = $id");
$pegawai = $query->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h3>Nama : <?= $pegawai["nama"] ?></h3>

    <label for="">Jenis Kelamin : </label>
    <label for=""><?= $pegawai["jenis_kelamin"] ?></label>
    <br><br>
    <label for="">Alamat : </label>
    <label for=""><?= $pegawai["alamat"] ?></label>
    <br><br>
    <label for="">Tempat Lahir : </label>
    <label for=""><?= $pegawai["tempat_lahir"] ?></label>
    <br><br>
    <label for="">Tanggal Lahir : </label>
    <label for=""><?=date('d-m-Y', strtotime($pegawai["tanggal_lahir"])) ?></label>
    <br><br>
    <label for="">Nomor Telepon : </label>
    <label for=""><?= $pegawai["nomor_seluler"] ?></label>
    <br><br>
    <label for="">status_perkawinan : </label>
    <label for=""><?= $pegawai["status_perkawinan"] ?></label>
    <br><br>

    <a href="list.php">Kembali</a>
</body>

</html>