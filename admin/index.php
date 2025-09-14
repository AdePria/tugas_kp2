<?php
session_start();
include "../db.php"; // pastikan path sesuai

// protect page (hanya admin yang bisa akses)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// inisialisasi pesan
$msg = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') $msg = "✅ Admin berhasil ditambahkan.";
    if ($_GET['msg'] === 'updated') $msg = "✅ Data admin berhasil diperbarui.";
    if ($_GET['msg'] === 'deleted') $msg = "✅ Admin berhasil dihapus.";
}

// ambil data admin dari database
$result = null;
$stmt = $conn->prepare("SELECT id_admin, nama, username, created_at FROM admin ORDER BY id_admin ASC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Admin</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 30px;
        color: #333;
    }
    .wrap {
        max-width: 1100px;
        margin: 0 auto;
    }
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    header h1 {
        color: #2c3e50;
        font-size: 28px;
        margin: 0;
    }
    .btn {
        display: inline-block;
        padding: 10px 16px;
        background: #3498db;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.2s ease-in-out;
    }
    .btn:hover {
        background: #2980b9;
    }
    .card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 15px;
    }
    th, td {
        padding: 14px 12px;
        text-align: left;
    }
    th {
        background: #3498db;
        color: #fff;
        font-weight: 600;
    }
    tr:nth-child(even) {
        background: #f9fbfc;
    }
    tr:hover {
        background: #eef6fd;
    }
    .actions a {
        margin-right: 10px;
        font-weight: 600;
        text-decoration: none;
    }
    .actions a:first-child {
        color: #2980b9;
    }
    .actions a:last-child {
        color: #e74c3c;
    }
    .msg {
        padding: 12px;
        margin-bottom: 16px;
        background: #eafaf1;
        color: #1d7a3c;
        border: 1px solid #c7f0d8;
        border-radius: 6px;
        font-size: 14px;
    }
.back { margin-top: 10px; display: inline-block; background-color: #797979ff; padding: 10px; border-radius: 10px; color: #fff; text-decoration: none; }
    
</style>
</head>
<body>
<div class="wrap">
    <header>
        <h1>📋 Daftar Admin</h1>
        <div>
            <a class="btn" href="tambah.php">+ Tambah Admin</a>
            <a style="margin-left:10px" class="btn" href="../dashboard_admin.php">🏠 Dashboard</a>
        </div>
    </header>

    <?php if ($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th style="width:220px">Created At</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$result || $result->num_rows === 0): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:24px;color:#888">
                            Belum ada data admin.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_admin']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= urlencode($row['id_admin']) ?>">✏️ Edit</a>
                                <a href="hapus.php?id=<?= urlencode($row['id_admin']) ?>"
                                   onclick="return confirm('Yakin ingin menghapus admin ini?');">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a class="back" href="../dashboard_admin.php">Kembali ke Dashboard</a>
</div>
</body>
</html>
