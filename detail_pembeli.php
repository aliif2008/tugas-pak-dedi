<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID Pembeli tidak ditemukan.");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM pembeli WHERE id_pembeli = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan.");
}

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembeli</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .container { background: #fff; padding: 20px; border-radius: 8px; width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .aksi { margin-top: 20px; text-align: center; }
        .aksi a { text-decoration: none; margin: 0 5px; padding: 8px 12px; border-radius: 5px; color: #fff; }
        .edit { background: #3498db; }
        .hapus { background: #e74c3c; }
        .kembali { background: #2ecc71; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Detail Pembeli</h2>
        <table>
            <tr><td><b>ID Pembeli</b></td><td><?= $row['id_pembeli'] ?></td></tr>
            <tr><td><b>Nama</b></td><td><?= $row['nama_pembeli'] ?></td></tr>
            <tr><td><b>No HP</b></td><td><?= $row['no_hp'] ?></td></tr>
            <tr><td><b>Alamat</b></td><td><?= $row['alamat_pembeli'] ?></td></tr>
        </table>

        <div class="aksi">
            <a href="edit_pembeli.php?id=<?= $row['id_pembeli'] ?>" class="edit">Edit</a>
            <a href="hapus_pembeli.php?id=<?= $row['id_pembeli'] ?>" class="hapus" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</a>
            <a href="pembeli.php" class="kembali">Kembali</a>
        </div>
    </div>
</body>
</html>
