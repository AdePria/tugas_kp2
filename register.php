<?php
include "db.php";

$pesan = "";

if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO mahasiswa (nama, nim, email, username, password) VALUES (?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nama, $nim, $email, $username, $password);

    if ($stmt->execute()) {
        $pesan = "<span style='color:green;'>Register berhasil! Silakan <a href='index.php'>Login</a></span>";
    } else {
        $pesan = "<span style='color:red;'>Gagal register: " . $conn->error . "</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display:flex;
            height:100vh;
            justify-content:center;
            align-items:center;
        }
        .container {
            background: white;
            border:1px solid #ccc;
            padding:30px;
            border-radius:10px;
            box-shadow:0 4px 8px rgba(0,0,0,0.1);
            width:320px;
            text-align:center;
        }
        .container h2 {
            margin-bottom:20px;
        }
        .container input {
            display:block;
            margin:10px auto;
            padding:10px;
            width:90%;
            border:1px solid #ccc;
            border-radius:5px;
        }
        .container button {
            padding:10px;
            width:95%;
            background:#007bff;
            border:none;
            color:white;
            border-radius:5px;
            cursor:pointer;
            font-weight:bold;
        }
        .container button:hover {
            background:#0056b3;
        }
        .link {
            margin-top:15px;
            font-size:14px;
        }
        .link a {
            color:#007bff;
            text-decoration:none;
        }
        .link a:hover {
            text-decoration:underline;
        }
        .msg {
            margin-bottom:15px;
            font-size:14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Mahasiswa</h2>

        <?php if ($pesan): ?>
            <div class="msg"><?= $pesan; ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="nama" placeholder="Nama" required />
            <input type="text" name="nim" placeholder="NIM" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit" name="register">Register</button>
        </form>

        <div class="link">
            Sudah punya akun? <a href="index.php">Login</a>
        </div>
    </div>
</body>
</html>
