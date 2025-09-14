<?php
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "_kampus");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$id = intval($_GET['id']);
$result = $koneksi->query("SELECT * FROM dosen WHERE id_dosen = $id");
$dosen = $result->fetch_assoc();

if (!$dosen) {
    die("Data dosen tidak ditemukan!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = $_POST['nama'];
    $nidn     = $_POST['nidn'];
    $email    = $_POST['email'];
    $username = $_POST['username'];

    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $sql = "UPDATE dosen 
                SET nama='$nama', nidn='$nidn', email='$email', username='$username', password='$password' 
                WHERE id_dosen=$id";
    } else {
        $sql = "UPDATE dosen 
                SET nama='$nama', nidn='$nidn', email='$email', username='$username' 
                WHERE id_dosen=$id";
    }

    if ($koneksi->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Dosen</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            padding-top: 40px;
        }

        .container {
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            margin-bottom: 20px;
            color: #007bff;
            font-size: 22px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #333;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
        }

        .btn-update {
            width: 100%;
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-update:hover {
            background: #218838;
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

        .container-btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Dosen</h2>
        <form method="post">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($dosen['nama']); ?>" required>

            <label>NIDN:</label>
            <input type="text" name="nidn" value="<?= htmlspecialchars($dosen['nidn']); ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($dosen['email']); ?>" required>

            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($dosen['username']); ?>" required>

            <label>Password (kosongkan jika tidak diganti):</label>
            <input type="password" name="password">

            <div class="container-btn">
                <button type="submit" class="btn-update">Update</button>
                <a href="index.php" class="back">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

