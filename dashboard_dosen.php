<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Dosen</title>
  <style>
    /* Reset dasar */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f4f6f9;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: #007bff;
      color: white;
      padding: 25px;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 25px;
      flex-wrap: wrap;
      padding: 40px 20px;
    }

    .card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      width: 230px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }

    .card h3 {
      margin-bottom: 20px;
      font-size: 18px;
      color: #222;
    }

    .button {
      display: inline-block;
      padding: 10px 18px;
      border-radius: 6px;
      text-decoration: none;
      background: #007bff;
      color: white;
      font-weight: 500;
      transition: background 0.2s;
    }
    .button:hover { background: #0056b3; }

    .footer-btns {
      text-align: center;
      padding: 25px;
      background: #fff;
      border-top: 1px solid #ddd;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      margin: 0 10px;
      border-radius: 6px;
      font-weight: 500;
      text-decoration: none;
      color: white;
      transition: background 0.2s;
    }
    .btn-back { background: #6c757d; }
    .btn-back:hover { background: #5a6268; }
    .btn-logout { background: #dc3545; }
    .btn-logout:hover { background: #b52a37; }
  </style>
</head>
<body>
  <header>Selamat Datang, Dosen</header>

  <div class="container">
    <div class="card">
      <h3>Profil Saya</h3>
      <a href="./dosen/profil.php" class="button">Buka</a>
    </div>
    <div class="card">
      <h3>Mahasiswa</h3>
      <a href="./mahasiswa/kelola_mahasiswa.php" class="button">Buka</a>
    </div>
    
  </div>

  <div class="footer-btns">
    <a href="logout.php" class="btn btn-logout">Logout</a>
  </div>
</body>
</html>
