<?php
// create.php
require 'function.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idproduct = $_POST['idproduct'];
    $namaproduct = $_POST['namaproduct'];
    $jeniskain = $_POST['jeniskain'];
    $motif = $_POST['motif'];
    $warna = $_POST['warna'];
    $ukuran = $_POST['ukuran'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];   
            $sql = "INSERT INTO product (id_product, nama_product, jenis_kain, motif, warna, ukuran, harga, stok,) VALUES ('$idproduct', '$namaproduct', '$jeniskain', '$motif', '$warna', '$harga', '$stok')";
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2>Tambah Produk Baru</h2>
    <form action="create.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>id product:</label>
            <input type="int" name="idproduct" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>nama product:</label>
            <input type="varchar" name="namaproduct" class="form-control" required>
        </div>
        <div class="form-group">
            <label>jenis kain:</label>
            <input type="varchar" name="jeniskain" class="form-control" required>
        </div>
        <div class="form-group">
            <label>motif:</label>
            <input type="varchar" name="motif" class="form-control" required>
        </div>
        <div class="form-group">
            <label>warna:</label>
            <input type="varchar" name="warna" class="form-control" required>
        </div>
        <div class="form-group">
            <label>ukuran:</label>
            <input type="varchar" name="ukuran" class="form-control" required>
        </div>
        <div class="form-group">
            <label>harga:</label>
            <input type="varchar" name="harga" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>