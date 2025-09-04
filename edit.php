<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak ada!";
    exit;
}

if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga']; // ✅ tambahkan harga

    $update = "UPDATE barang SET nama_barang='$nama', stok='$stok', harga='$harga' WHERE id_barang='$id'";
    if(mysqli_query($conn, $update)){
        header("Location: detail.php?id=$id");
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 30px; }
        form {
            background: #fff; padding: 20px; border-radius: 8px;
            max-width: 400px; margin: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        label { display: block; margin: 10px 0 5px; }
        input[type=text], input[type=number] {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        button {
            margin-top: 15px; padding: 10px 15px; border: none;
            background: #3498db; color: #fff; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #2980b9; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Edit Barang</h2>
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="<?= $row['nama_barang'] ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $row['stok'] ?>" required>

        <!-- ✅ Tambahkan harga -->
        <label>Harga</label>
        <input type="number" name="harga" value="<?= $row['harga'] ?>" required>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
