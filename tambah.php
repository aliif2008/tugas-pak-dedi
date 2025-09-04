<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $id = mysqli_real_escape_string($conn, $_POST['id_barang']); 
    $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);

    $sql = "INSERT INTO barang (id_barang, nama_barang, stok, harga) 
            VALUES ('$id', '$nama', '$stok', '$harga')";

    if(mysqli_query($conn, $sql)){
        header("Location: barang.php");
        exit;
    } else {
        echo "Gagal tambah data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 30px; }
        form {
            background: #fff; padding: 20px; border-radius: 8px;
            max-width: 400px; margin: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; }
        label { display: block; margin: 10px 0 5px; }
        input[type=text], input[type=number] {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        button {
            margin-top: 15px; padding: 10px 15px; border: none;
            background: #2ecc71; color: #fff; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #27ae60; }
        .back {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background: #3498db;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
        }
        .back:hover { background: #2980b9; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Tambah Barang</h2>
        <label>ID Barang</label>
        <input type="text" name="id_barang" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>

        <label>Stok</label>
        <input type="number" name="stok" required>

        <!-- ✅ tambahan harga -->
        <label>Harga</label>
        <input type="number" name="harga" required>

        <button type="submit" name="simpan">Simpan</button>
        <a href="barang.php" class="back">Kembali</a>
    </form>
</body>
</html>
