<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $id_barang   = $_POST['id_barang'];
    $id_pembeli  = $_POST['id_pembeli'];
    $jml_beli    = $_POST['jml_beli'];

    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id_barang='$id_barang'"));
    $harga = $barang['harga'];
    $stok  = $barang['stok'];

    if($jml_beli > $stok){
        echo "<script>alert('Stok tidak mencukupi!'); window.location='index.php';</script>";
        exit;
    }
    $total_harga   = $harga * $jml_beli;
    $tgl_pembelian = date("Y-m-d H:i:s");

    $insert = mysqli_query($conn, "INSERT INTO pembelian (id_barang, id_pembeli, jml_beli, total_harga, tgl_pembelian)
                                   VALUES ('$id_barang','$id_pembeli','$jml_beli','$total_harga','$tgl_pembelian')");

    if($insert){
        echo "<script>alert('Transaksi berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah transaksi');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        body {font-family:Arial,sans-serif;background:#f4f6f9;padding:40px;}
        .form-box {background:#fff;padding:20px;border-radius:10px;max-width:500px;margin:auto;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        h2 {text-align:center;margin-bottom:20px;}
        label {display:block;margin-top:10px;text-align:left;}
        select,input {width:100%;padding:8px;margin-top:5px;border:1px solid #ddd;border-radius:5px;}
        button {margin-top:15px;padding:10px;background:#27ae60;color:#fff;border:none;border-radius:5px;width:100%;cursor:pointer;}
        button:hover {background:#2ecc71;}
        .back {display:block;text-align:center;margin-top:15px;}
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Transaksi</h2>
        <form method="post">
            <label>Pilih Barang</label>
            <select name="id_barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                $barang = mysqli_query($conn, "SELECT * FROM barang");
                while($b = mysqli_fetch_assoc($barang)){
                    echo "<option value='".$b['id_barang']."'>".$b['nama_barang']." (Stok: ".$b['stok'].", Rp ".number_format($b['harga'],0,',','.').")</option>";
                }
                ?>
            </select>

            <label>Pilih Pembeli</label>
            <select name="id_pembeli" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php
                $pembeli = mysqli_query($conn, "SELECT * FROM pembeli");
                while($p = mysqli_fetch_assoc($pembeli)){
                    echo "<option value='".$p['id_pembeli']."'>".$p['nama_pembeli']."</option>";
                }
                ?>
            </select>

            <label>Jumlah Beli</label>
            <input type="number" name="jml_beli" min="1" required>

            <button type="submit" name="simpan">Simpan</button>
        </form>
        <a href="index.php" class="back">Kembali</a>
    </div>
</body>
</html>
