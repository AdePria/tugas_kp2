<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; padding:20px; }
        a { margin-right:10px; }
    </style>
</head>
<body>
    <h2>Selamat datang, <?= $_SESSION['nama']; ?> (<?= $_SESSION['role']; ?>)</h2>
    <a href="logout.php">Logout</a>

    <?php if ($_SESSION['role'] == 'admin'): ?>
        <p>Menu Admin: Kelola Admin, Dosen, Mahasiswa</p>
    <?php elseif ($_SESSION['role'] == 'dosen'): ?>
        <p>Menu Dosen: Data perkuliahan (contoh)</p>
    <?php else: ?>
        <p>Menu Mahasiswa: Lihat KRS, Nilai (contoh)</p>
    <?php endif; ?>
</body>
</html>
