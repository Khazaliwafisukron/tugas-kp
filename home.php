<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Selamat Datang</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .welcome-card {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
      width: 350px;
      animation: fadeIn 1s ease-in-out;
    }
    .welcome-card h2 {
      margin-bottom: 15px;
      color: #333;
    }
    .welcome-card p {
      font-size: 16px;
      color: #555;
      margin-bottom: 25px;
    }
    .btn-logout {
      display: inline-block;
      padding: 10px 20px;
      background: #dc3545;
      color: #fff;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .btn-logout:hover {
      background: #b52a37;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="welcome-card">
    <h2>👋 Selamat Datang!</h2>
    <p>Halo <b><?php echo $_SESSION['nama']; ?></b>, senang melihatmu kembali.</p>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</body>
</html>
