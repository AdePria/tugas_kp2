<?php
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$id = $_GET['id'];
$sql = "DELETE FROM dosen WHERE id_dosen = $id";

if ($koneksi->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $koneksi->error;
}
?>
