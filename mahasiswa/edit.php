<?php
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$id = $_GET['id'] ?? 0;
$result = $koneksi->query("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $email = $_POST['email'];
    $username = $_POST['username'];

    $update = $koneksi->query("UPDATE mahasiswa 
                               SET nama='$nama', nim='$nim', email='$email', username='$username' 
                               WHERE id_mahasiswa=$id");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Gagal update: " . $koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 40%;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #007bff;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #0056b3;
        }
        a.back {
            display: inline-block;
            margin-left: 10px;
            background: #6c757d;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        a.back:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Mahasiswa</h2>
        <form method="post">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= $row['nama'] ?>" required>

            <label>NIM:</label>
            <input type="text" name="nim" value="<?= $row['nim'] ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= $row['email'] ?>" required>

            <label>Username:</label>
            <input type="text" name="username" value="<?= $row['username'] ?>" required>

            <button type="submit">Update</button>
            <a href="index.php" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>
