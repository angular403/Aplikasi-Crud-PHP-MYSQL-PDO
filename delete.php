<?php 
include("connection.php");

$id = $_GET["id"];

try {
   $db->query( "DELETE FROM pegawai WHERE id = " . $_GET["id"]);
    header("Location:list.php");
} catch (Exception $e) {
    echo "Gagal Menghapus Data : " . $e->getMessage();
}
?>