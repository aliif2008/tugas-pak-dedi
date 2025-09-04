<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM barang WHERE id_barang = '$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: barang.php");
    } else {
        echo "Gagal hapus data: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ada!";
}
?>
