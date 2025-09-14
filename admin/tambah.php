<?php
session_start();
include "../db.php";

// proteksi hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$error = "";
if (isset($_POST['submit'])) {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama === "" || $username === "" || $password === "") {
        $error = "Semua field wajib diisi.";
    } else {
        // cek username unik
        $c = $conn->prepare("SELECT id_admin FROM admin WHERE username = ? LIMIT 1");
        $c->bind_param("s", $username);
        $c->execute();
        $c->store_result();

        if ($c->num_rows > 0) {
            $error = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO admin (nama, username, password, created_at) VALUES (?, ?, ?, NOW())");
            $ins->bind_param("sss", $nama, $username, $hash);

            if ($ins->execute()) {
                header("Location: index.php?msg=added");
                exit;
            } else {
                $error = "Terjadi kesalahan saat menyimpan.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Admin</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f4f7fb;
        margin: 0;
        padding: 30px;
        color: #333;
    }
    .wrap {
        max-width: 600px;
        margin: 0 auto;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }
    .card {
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }
    label {
        display: block;
        margin-top: 12px;
        font-weight: 600;
        color: #444;
    }
    input {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #dfe7f1;
        border-radius: 8px;
        font-size: 14px;
    }
    .btn {
        display: inline-block;
        margin-top: 18px;
        padding: 10px 18px;
        background: #007bff;
        color: #fff;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
    }
    .btn:hover {
        background: #0069d9;
    }
    .btn-cancel {
        display: inline-block;
        margin-left: 10px;
        padding: 10px 18px;
        background: #6c757d;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-cancel:hover {
        background: #5a6268;
    }
    .error {
        background: #ffe6e6;
        color: #8a1b1b;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 12px;
        font-size: 14px;
    }
</style>
</head>
<body>
<div class="wrap">
    <h2>Tambah Admin</h2>
    <div class="card">
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Nama</label>
            <input type="text" name="nama" required value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">

            <label>Username</label>
            <input type="text" name="username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit" name="submit">Simpan</button>
            <a class="btn-cancel" href="index.php">Batal</a>
        </form>
    </div>
</div>
</body>
</html>
