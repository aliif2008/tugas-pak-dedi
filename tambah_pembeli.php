<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_pembeli'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat_pembeli'];

    $sql = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat_pembeli) 
            VALUES ('$nama', '$no_hp', '$alamat')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Data pembeli berhasil ditambahkan'); 
              window.location='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembeli</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e4e2e2ff;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(30, 255, 0, 1);
        }
        h1 { text-align: center; }
        form {
            display: flex;
            flex-direction: column;
        }
        label { margin-top: 10px; }
        input, textarea {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            border: none;
            background: #2ecc71;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #27ae60; }
        .back {
            display: inline-block;
            margin-top: 15px;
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
    <div class="container">
        <h1>Tambah Pembeli</h1>
        <form method="post">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required>

            <label>No HP</label>
            <input type="text" name="no_hp" required>

            <label>Alamat</label>
            <textarea name="alamat_pembeli" rows="3" required></textarea>

            <button type="submit" name="simpan">Simpan</button>
        </form>
        <a href="pembeli.php" class="back">Kembali</a>
    </div>
</body>
</html>
