<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="insert.php" method="post">

        <h3>Form Tambah Data</h3>
        <label for="">Nama : </label>
        <input type="text" name="nama" placeholder="Nama"><br><br>

        <label for="">Jenis Kelamin : </label>
        <select name="jenis_kelamin" id="">
            <option value="laki-laki">Laki-Laki</option>
            <option value="perempuan">Perempuan</option>
        </select>
        <br><br>
        <label for="">Alamat : </label>
        <textarea name="alamat" id=""></textarea><br><br>

        <label for="">Tempat Lahir : </label>
        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"><br><br>

        <label for="">Tanggal Lahir : </label>
        <input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir"><br><br>

        <label for="">Telepon : </label>
        <input type="text" name="nomor_seluler" placeholder="Nomor Seluler"><br><br>

        <label for="">Status Perkawinan : </label>
        <select name="status_perkawinan" id="">
            <option value="kawin">Kawin</option>
            <option value="belum_kawin">Belum Kawin</option>
        </select>

        <button type="submit">Simpan</button>
        <a href="list.php">Kembali</a>

    </form>
</body>

</html>