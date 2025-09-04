<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "DELETE FROM pembeli WHERE id_pembeli = '$id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Data berhasil dihapus'); window.location='pembeli.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
