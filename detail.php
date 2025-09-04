<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Barang tidak ditemukan!";
        exit;
    }
} else {
    echo "ID barang tidak diberikan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 30px; }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; }
        p { margin: 10px 0; font-size: 16px; }
        .aksi {
            margin-top: 20px;
            text-align: center;
        }
        .aksi a {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            padding: 8px 14px;
            margin: 0 5px;
            border-radius: 4px;
        }
        .edit { background: #3498db; }
        .hapus { background: #e74c3c; }
        .back { background: #2ecc71; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Detail Barang</h2>
        <p><b>ID Barang:</b> <?= $row['id_barang'] ?></p>
        <p><b>Nama Barang:</b> <?= $row['nama_barang'] ?></p>
        <p><b>Stok:</b> <?= $row['stok'] ?></p>
        <p><b>Harga:</b> Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>

        <div class="aksi">
            <a href="edit.php?id=<?= $row['id_barang'] ?>" class="edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id_barang'] ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
            <a href="barang.php" class="back">Kembali</a>
        </div>
    </div>
</body>
</html>
