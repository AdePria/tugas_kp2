<?php
session_start();
include "db.php";

$error = "";

// Jika form login dikirim
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if (!empty($username) && !empty($password) && !empty($role)) {
        // Pilih tabel sesuai role
        if ($role == "admin") {
            $sql = "SELECT * FROM admin WHERE username=? LIMIT 1";
            $id_field = "id_admin";
        } elseif ($role == "dosen") {
            $sql = "SELECT * FROM dosen WHERE username=? LIMIT 1";
            $id_field = "id_dosen";
        } else {
            $sql = "SELECT * FROM mahasiswa WHERE username=? LIMIT 1";
            $id_field = "id_mahasiswa";
        }

        // Query pakai prepared statement
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();

        if ($data) {
            $valid = false;

            // cek password plain
            if ($password === $data['password']) {
                $valid = true;
            }
            // cek password MD5
            elseif (md5($password) === $data['password']) {
                $valid = true;
            }
            // cek password_hash (bcrypt/argon2)
            elseif (password_verify($password, $data['password'])) {
                $valid = true;
            }

            if ($valid) {
                // simpan session
                $_SESSION['role'] = $role;
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['id']   = $data[$id_field];

                // redirect sesuai role
                if ($role == "admin") {
                    header("Location: dashboard_admin.php");
                } elseif ($role == "dosen") {
                    header("Location: dashboard_dosen.php");
                } else {
                    header("Location: welcome_mahasiswa.php");
                }
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 340px;
            text-align: center;
        }
        .container h2 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #333;
        }
        .container input,
        .container select {
            display: block;
            margin: 12px auto;
            padding: 12px;
            width: 90%;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            background: #fff;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .container input:focus,
        .container select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        .container select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%23007bff' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5.5l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 14px;
            padding-right: 40px;
        }
        .container button {
            padding: 12px;
            width: 95%;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        .container button:hover {
            background: #0056b3;
        }
        .link {
            margin-top: 15px;
            font-size: 14px;
        }
        .link a {
            color: #007bff;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        .error {
            margin-bottom: 15px;
            color: red;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            
            <select name="role" id="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="dosen">Dosen</option>
                <option value="mahasiswa">Mahasiswa</option>
            </select>

            <button type="submit" name="login">Login</button>
        </form>

        <div class="link" id="registerLink" style="display:none;">
            Belum punya akun? <a href="register.php">Register Mahasiswa</a>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById("role");
        const registerLink = document.getElementById("registerLink");

        roleSelect.addEventListener("change", function() {
            registerLink.style.display = (this.value === "mahasiswa") ? "block" : "none";
        });
    </script>
</body>
</html>
