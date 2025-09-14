<?php
$host = "127.0.0.1:3307";
$user = "root";
$pass = "";
$db   = "_kampus";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
