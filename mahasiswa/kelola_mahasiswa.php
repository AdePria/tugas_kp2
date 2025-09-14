<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:20px; }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
        th { background:#007bff; color:#fff; }
        tr:hover { background:#f1f1f1; }
        .btn { padding:6px 12px; border-radius:5px; text-decoration:none; font-size:14px; }
        .btn-add { background:#28a745; color:#fff; }
        .btn-add:hover { background:#218838; }
        .btn-edit { background:#007bff; color:#fff; }
        .btn-edit:hover { background:#0056b3; }
        .btn-delete { background:#dc3545; color:#fff; }
        .btn-delete:hover { background:#b52a37; }
            .back { margin-top: 10px; display: inline-block; background-color: #797979ff; padding: 10px; border-radius: 10px; color: #fff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Email</th>
            <th>Username</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id_mahasiswa']; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['username']); ?></td>
            
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="../dashboard_dosen.php" class="back">Kembali</a>
</body>
</html>
