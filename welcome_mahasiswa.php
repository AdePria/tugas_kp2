<?php
session_start();

// Cek login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: index.php");
    exit;
}

$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .box {
            background:white;
            padding:40px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        h2 {
            color:#333;
            margin-bottom:20px;
        }
        a {
            display:inline-block;
            margin-top:20px;
            padding:10px 20px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
        a:hover {
            background:#0056b3;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Selamat Datang, <?= htmlspecialchars($nama); ?> 🎉</h2>
        <p>Anda berhasil login sebagai Mahasiswa.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
