<?php
session_start();
include "../db.php";

// pastikan sudah login dan role dosen
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "dosen") {
    header("Location: ../login.php");
    exit();
}

$id = intval($_SESSION['id']);

// ambil data dosen dari database
$sql = "SELECT * FROM dosen WHERE id_dosen = $id";
$result = mysqli_query($conn, $sql);
$dosen = mysqli_fetch_assoc($result);

if (!$dosen) {
    echo "Data dosen tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Dosen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        table td:first-child {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .btn-back {
            background: #6c757d;
            color: white;
        }
        .btn-back:hover { background: #5a6268; }
    </style>
</head>
<body>
    <header>
        <h1>Profil Saya</h1>
    </header>

    <div class="container">
        <h2>Data Dosen</h2>
        <table>
            <tr>
                <td>Nama</td>
                <td><?= htmlspecialchars($dosen['nama']); ?></td>
            </tr>
            <tr>
                <td>NIDN</td>
                <td><?= htmlspecialchars($dosen['nidn']); ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?= htmlspecialchars($dosen['email']); ?></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><?= htmlspecialchars($dosen['username']); ?></td>
            </tr>
            <tr>
                <td>Dibuat</td>
                <td><?= htmlspecialchars($dosen['created_at']); ?></td>
            </tr>
        </table>

        <a href="../dashboard_dosen.php" class="btn btn-back">Kembali</a>
    </div>
</body>
</html>
