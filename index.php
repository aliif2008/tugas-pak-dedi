<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Navbar Home, Pembeli, Barang</title>
    <!-- Tambahkan Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {margin:0;font-family:Arial,sans-serif;background:#f4f6f9;}
        .navbar {background:#2c3e50;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;}
        .navbar .logo {color:#fff;font-size:20px;font-weight:bold;text-transform:uppercase;letter-spacing:2px;}
        .navbar ul {list-style:none;margin:0;padding:0;display:flex;}
        .navbar ul li {margin-left:20px;}
        .navbar ul li a {text-decoration:none;color:#ecf0f1;font-size:16px;padding:8px 14px;border-radius:5px;transition:0.3s;}
        .navbar ul li a:hover {background:#3498db;color:#fff;}
        .content {padding:40px;text-align:center;}
        .btn {display:inline-block;padding:8px 14px;background:#27ae60;color:#fff;border-radius:5px;text-decoration:none;font-size:14px;}
        .btn:hover {background:#2ecc71;}
        table {width:100%;border-collapse:collapse;margin-top:20px;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        th,td {padding:12px;border:1px solid #ddd;text-align:center;}
        th {background:#3498db;color:#fff;}
        .header-row {margin-bottom:15px;display:flex;justify-content:space-between;align-items:center;}
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">TRIFTING</div>
        <ul>
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="pembeli.php">Pembeli</a></li>
            <li><a href="barang.php">Barang</a></li>
        </ul>
    </div>

    <div class="content container">
        <h1 class="mb-3">Selamat Datang di Toko TRIFTING</h1>
        <div class="header-row">
            <h2>Data Pembelian</h2>
            <a href="tambah_transaksi.php" class="btn btn-success">+ Tambah Transaksi</a>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Nama Pembeli</th>
                    <th>Jumlah Beli</th>
                    <th>Total Harga</th>
                    <th>Tanggal Pembelian</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT pb.id_pembelian, b.nama_barang, p.nama_pembeli, pb.jml_beli, pb.total_harga, pb.tgl_pembelian
                        FROM pembelian pb
                        JOIN barang b ON pb.id_barang = b.id_barang
                        JOIN pembeli p ON pb.id_pembeli = p.id_pembeli
                        ORDER BY pb.id_pembelian DESC";
                $result = mysqli_query($conn, $sql);
                $no = 1;

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                                <td>".$no++."</td>
                                <td>".$row['nama_barang']."</td>
                                <td>".$row['nama_pembeli']."</td>
                                <td>".$row['jml_beli']."</td>
                                <td>Rp ".number_format($row['total_harga'],0,',','.')."</td>
                                <td>".$row['tgl_pembelian']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Belum ada transaksi</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
