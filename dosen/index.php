<?php
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$result = $koneksi->query("SELECT * FROM dosen ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Dosen</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; }
        h2 { color: #007bff; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #007bff; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        a.button { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; }
        .tambah { background: #28a745; }
        .edit { background: #ffc107; }
        .hapus { background: #dc3545; }
        .back { margin-top: 10px; display: inline-block; background-color: #797979ff; padding: 10px; border-radius: 10px; color: #fff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>📚 Daftar Dosen</h2>
    <a href="tambah.php" class="button tambah">+ Tambah Dosen</a>
    <br><br>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIDN</th>
            <th>Email</th>
            <th>Username</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_dosen'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nidn'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_dosen'] ?>" class="button edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id_dosen'] ?>" class="button hapus" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">Belum ada data dosen.</td></tr>
        <?php endif; ?>
    </table>
    <br>
    <a href="../dashboard_admin.php" class="back">Kembali ke Dashboard</a>
</body>
</html>
