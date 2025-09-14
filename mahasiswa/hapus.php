<?php
// hapus.php

// koneksi database
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// cek apakah ada parameter id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // pastikan angka biar aman

    // query hapus
    $sql = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id";

    if ($koneksi->query($sql) === TRUE) {
        // kembali ke index dengan pesan sukses
        header("Location: index.php?status=deleted");
        exit();
    } else {
        // tampilkan error jika query gagal
        echo "Gagal menghapus data: " . $koneksi->error;
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
