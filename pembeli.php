<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembeli</title>

    <!-- Tambahkan Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e4e2e2ff;
        }

        .navbar {
            background: #00ff88ff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            color: #000000ff;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: #000000ff;
            font-size: 16px;
            padding: 8px 14px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .navbar ul li a:hover,
        .navbar ul li a.active {
            background: #55555552;
            color: #000000ff;
        }

        .content {
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #ffffffff;
            box-shadow: 0 2px 6px rgba(30, 255, 0, 1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #000000ff;
            text-align: center;
        }

        th {
            background: #000000ff;
            color: #fff;
        }

        .aksi a {
            margin: 0 5px;
            text-decoration: none;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .Detail { background: #3498db; }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .tambah-btn {
            display: inline-block;
            text-decoration: none;
            background: #2ecc71;
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .tambah-btn:hover {
            background: #27ae60;
        }

        .search-box input[type=text] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .search-box button {
            padding: 8px 12px;
            border: none;
            background: #3498db;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Thrift</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pembeli.php" class="active">Pembeli</a></li>
            <li><a href="barang.php">Barang</a></li>
        </ul>
    </div>

    <div class="content container">
        <h1 class="mb-4">Data Pembeli</h1>

        <div class="action-bar">
            <div class="search-box">
                <form method="GET" action="" class="d-flex gap-2">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari pembeli..."
                        value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <a href="tambah_pembeli.php" class="btn btn-success tambah-btn">+ Tambah Pembeli</a>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id Pembeli</th>
                    <th>Nama Pembeli</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";

            if ($keyword != "") {
                $keyword = mysqli_real_escape_string($conn, $keyword);
                $sql = "SELECT * FROM pembeli 
                        WHERE id_pembeli LIKE '%$keyword%'
                        OR nama_pembeli LIKE '%$keyword%'
                        OR no_hp LIKE '%$keyword%'
                        OR alamat_pembeli LIKE '%$keyword%'";
            } else {
                $sql = "SELECT * FROM pembeli";
            }

            $result = mysqli_query($conn, $sql) or die("Query error: " . mysqli_error($conn));

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td>".$row['id_pembeli']."</td>
                            <td>".$row['nama_pembeli']."</td>
                            <td>".$row['no_hp']."</td>
                            <td>".$row['alamat_pembeli']."</td>
                            <td class='aksi'>
                                <a href='detail_pembeli.php?id=".$row['id_pembeli']."' class='btn btn-info btn-sm'>Detail</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data pembeli</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>
