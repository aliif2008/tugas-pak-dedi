<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM pembeli WHERE id_pembeli = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan.");
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $update = "UPDATE pembeli 
               SET nama_pembeli='$nama', no_hp='$no_hp', alamat_pembeli='$alamat' 
               WHERE id_pembeli='$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='pembeli.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pembeli</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .container { background: #fff; padding: 20px; border-radius: 8px; width: 400px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: #0066ffff; border: none; color: white; font-size: 16px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Pembeli</h2>
        <form method="POST">
            <label>Nama Pembeli</label>
            <input type="text" name="nama" value="<?= $row['nama_pembeli'] ?>" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?= $row['no_hp'] ?>" required>

            <label>Alamat</label>
            <textarea name="alamat" required><?= $row['alamat_pembeli'] ?></textarea>

            <button type="submit" name="update">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>
