<?php
session_start();
include "../db.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php"); exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php"); exit;
}
$id = (int)$_GET['id'];

$error = "";
// ambil data
$s = $conn->prepare("SELECT id_admin, nama, username FROM admin WHERE id_admin = ? LIMIT 1");
$s->bind_param("i", $id);
$s->execute();
$res = $s->get_result();
if ($res->num_rows === 0) {
    header("Location: index.php"); exit;
}
$row = $res->fetch_assoc();

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password']; // bisa kosong -> artinya tidak diganti

    if ($nama === "" || $username === "") {
        $error = "Nama dan username wajib diisi.";
    } else {
        // cek username unik kecuali dirinya sendiri
        $c = $conn->prepare("SELECT id_admin FROM admin WHERE username = ? AND id_admin <> ? LIMIT 1");
        $c->bind_param("si", $username, $id);
        $c->execute();
        $c->store_result();
        if ($c->num_rows > 0) {
            $error = "Username sudah digunakan oleh akun lain.";
        } else {
            if ($password !== "") {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $u = $conn->prepare("UPDATE admin SET nama=?, username=?, password=? WHERE id_admin=?");
                $u->bind_param("sssi", $nama, $username, $hash, $id);
            } else {
                $u = $conn->prepare("UPDATE admin SET nama=?, username=? WHERE id_admin=?");
                $u->bind_param("ssi", $nama, $username, $id);
            }
            if ($u->execute()) {
                header("Location: index.php?msg=updated");
                exit;
            } else {
                $error = "Gagal menyimpan perubahan.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Admin</title>
<style>
    body{font-family:Inter,Arial;background:#f4f7fb;margin:0;padding:30px}
    .wrap{max-width:600px;margin:0 auto}
    .card{background:#fff;padding:22px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    label{display:block;margin-top:10px;font-weight:600}
    input{width:100%;padding:10px;margin-top:6px;border:1px solid #dfe7f1;border-radius:8px}
    .btn{margin-top:14px;padding:10px 14px;background:#0b79ff;color:#fff;border-radius:8px;border:none;cursor:pointer}
    .cancel{margin-left:10px;text-decoration:none;color:#666}
    .error{background:#ffe6e6;color:#8a1b1b;padding:10px;border-radius:6px;margin-bottom:10px}
    .hint{font-size:13px;color:#666;margin-top:6px}
    .cancel {
            display: inline-block;
            margin-left: 10px;
            background: #6c757d;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        .cancel:hover {
            background: #5a6268;
        }
</style>
</head>
<body>
<div class="wrap">
    <h2>Edit Admin</h2>
    <div class="card">
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Nama</label>
            <input type="text" name="nama" required value="<?= htmlspecialchars($row['nama']) ?>">

            <label>Username</label>
            <input type="text" name="username" required value="<?= htmlspecialchars($row['username']) ?>">

            <label>Password <span class="hint">(kosongkan jika tidak ingin mengganti)</span></label>
            <input type="password" name="password">

            <button class="btn" type="submit" name="submit">Simpan Perubahan</button>
            <a class="cancel" href="index.php">Batal</a>
        </form>
    </div>
    

</div>
</body>
</html>
