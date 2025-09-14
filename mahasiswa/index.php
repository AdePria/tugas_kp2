<?php
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari tabel mahasiswa
$result = $koneksi->query("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        h2 { text-align: center; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007bff; color: white; }
        a.button {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            color: white;
        }
        .btn-add { background: #28a745; }
        .btn-edit { background: #ffc107; }
        .btn-delete { background: #dc3545; }
    </style>
</head>
<body>
    <h2>Kelola Mahasiswa</h2>
    <div style="text-align:center; margin-bottom:15px;">
        <a href="tambah.php" class="button btn-add">+ Tambah Mahasiswa</a>
        <a href="../dashboard_admin.php" class="button" style="background:#6c757d;">Kembali</a>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Email</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>".$no++."</td>
                <td>".$row['nama']."</td>
                <td>".$row['nim']."</td>
                <td>".$row['email']."</td>
                <td>".$row['username']."</td>
                <td>
                    <a href='edit.php?id=".$row['id_mahasiswa']."' class='button btn-edit'>Edit</a>
                    <a href='hapus.php?id=".$row['id_mahasiswa']."' class='button btn-delete' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
