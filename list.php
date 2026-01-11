<?php 
include("connection.php");


$query = $db->query("SELECT * FROM pegawai");
$result = $query->fetchAll(PDO::FETCH_ASSOC);

// $query = mysqli_query($connection,"SELECT * FROM pegawai");
// $result = mysqli_fetch_all($query, MYSQLI_ASSOC);

?>



<!DOCTYPE html>

<body>
    <h1>Daftar List Pegawai </h1>

    <form action="search.php" method="GET">
        <input type="text" name="keyword" placeholder="Ketikan Pencarian ...">
        <button type="submit">Cari</button>
    </form>


    <br><br>
    <a href="add.php">Tambah Data</a><br><br>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <?php foreach ($result as $index => $pegawai) : ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><a href="profile.php?id=<?=  $pegawai["id"] ?>"><?=  $pegawai["nama"] ?></a></td>
            <td><?= $pegawai["jenis_kelamin"] ?></td>
            <td><?= $pegawai["alamat"] ?></td>
            <td colspan="2">
                <a href="edit.php?id=<?= $pegawai["id"] ?>">Edit</a> |
                <a href="delete.php?id=<?= $pegawai["id"] ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach ?>
    </table>

</body>

</html>