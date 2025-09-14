<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #007bff;
            padding: 15px;
            color: white;
            text-align: center;
        }
        .menu {
            display: flex;
            justify-content: center;
            margin-top: 40px;
            gap: 25px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        .logout {
            margin-top: 30px;
            text-align: center;
        }
        .logout a {
            padding: 10px 20px;
            background: red;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?> (Admin)</h2>
    </div>

    <div class="menu">
        <div class="card">
            <h3>Kelola Admin</h3>
            <a href="admin/index.php">Buka</a>
        </div>
        <div class="card">
            <h3>Kelola Dosen</h3>
            <a href="dosen/index.php">Buka</a>
        </div>
        <div class="card">
            <h3>Kelola Mahasiswa</h3>
            <a href="mahasiswa/index.php">Buka</a>
        </div>
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
