<?php

// ---------------------------
// 1. FUNGSI UNTUK KONEKSI DATABASE
// ---------------------------
function connectDB() {
    $servername = "localhost";
    $username = "root"; // Ganti dengan username database Anda
    $password = ""; // Ganti dengan password database Anda
    $dbname = "sistemtenun"; // Ganti dengan nama database Anda

    // Membuat koneksi
    $conn = new mysqli('localhost', 'root', '', 'sistemtenun');

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    return $conn;
}

// ---------------------------
// 2. FUNGSI UNTUK MENGAMBIL DATA PRODUK
// ---------------------------
function getProducts() {
    $conn = connectDB();
    $sql = "SELECT * FROM product ORDER BY id ";
    $result = $conn->query($sql);
    $products = [];

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $conn->close();
    return $products;
}

// ---------------------------
// 3. FUNGSI UNTUK MENAMBAHKAN PRODUK BARU
// ---------------------------
function addProduct($nama, $deskripsi, $harga, $stok, $gambar) {
    $conn = connectDB();
    
    // Melakukan sanitasi input
    $idproduct = $conn->real_escape_string('idproduct');
    $namaproduct = $conn->real_escape_string('namaproduct');
    $jeniskain = $conn->real_escape_string('jeniskain');
    $motif= $conn->real_escape_string('motif');
     $warna = $conn->real_escape_string('warna');
     $ukuran = $conn->real_escape_string('ukuran');
    $harga = floatval('harga');
    $stok = intval('stok');
    

    $sql = "INSERT INTO product (id_product, nama_product, jenis_kain, motif, warna, ukuran, harga, stok,) 
            VALUES ('$idproduct'$namaproduct','$jeniskain','$motif','$warna','$ukuran' '$harga', '$stok')";
    
    if ($conn->query($sql) === TRUE) {
        $conn->close();
        return true;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        $conn->close();
        return false;
    }
}


// ---------------------------
// 4. FUNGSI UNTUK MENAMPILKAN PESAN (ALERT)
// ---------------------------
function showAlert($message, $type = "success") {
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>";
    echo "  {$message}";
    echo "  <button type='button' class='close' data-dismiss='alert' aria-label='Close'>";
    echo "    <span aria-hidden='true'>&times;</span>";
    echo "  </button>";
    echo "</div>";
}

?>