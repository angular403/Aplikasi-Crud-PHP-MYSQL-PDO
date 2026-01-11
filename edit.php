<?php 
include("connection.php");


$id = $_GET["id"];
$query = $db->query("SELECT * FROM pegawai WHERE id = $id");
$pegawai = $query->fetch();

// $query = mysqli_query($connection,"SELECT * FROM pegawai WHERE id = $id");
// $pegawai = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $pegawai["id"] ?>">
        <h3>Form Update Data</h3>
        <label for="">Nama : </label>
        <input type="text" name="nama" placeholder="Nama" value="<?= $pegawai["nama"] ?>"><br><br>

        <label for="">Jenis Kelamin : </label>
        <select name="jenis_kelamin">
            <option value="Laki-Laki" <?php if($pegawai["jenis_kelamin"] ==  "Laki-Laki" ) echo "selected" ; ?>>
                Laki-Laki
            </option>
            <option value="Perempuan" <?php if($pegawai["jenis_kelamin"]=="Perempuan" ) echo "selected" ; ?>>
                Perempuan
            </option>
        </select>
        <br><br>
        <label for="">Alamat : </label>
        <textarea name="alamat" id=""><?= $pegawai["alamat"] ?></textarea><br><br>

        <label for="">Tempat Lahir : </label>
        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" value="<?=  $pegawai["tempat_lahir"]
            ?>"><br><br>

        <label for="">Tanggal Lahir : </label>
        <input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir" value="<?= $pegawai["tanggal_lahir"]
            ?>"><br><br>

        <label for="">Telepon : </label>
        <input type=" text" name="nomor_seluler" placeholder="Nomor Seluler"
            value="<?= $pegawai["nomor_seluler"]?>"><br><br>

        <label for="">Status Perkawinan : </label>
        <select name="status_perkawinan" id="">
            <option value="kawin" <?php if($pegawai["status_perkawinan"] == "kawin") echo "selected"; ?>>Kawin</option>
            <option value=" belum_kawin" <?php if($pegawai["status_perkawinan"] == "belum_kawin") echo "selected"; ?>>
                Belum Kawin</option>
        </select>

        <button type="submit">Simpan</button>
        <a href="list.php">Kembali</a>

    </form>
</body>

</html>