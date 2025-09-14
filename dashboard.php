<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    .header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 30px;
    }
    .logout {
      background: #6c757d; color: #fff;
      padding: 8px 14px; text-decoration: none; border-radius: 6px;
    }
    h2 { color: #333; }

    /* Grid card 3 kolom */
    .grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 3px 6px rgba(0,0,0,0.15);
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      text-decoration: none;
      color: inherit;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.25);
    }
    .card h3 {
      margin: 0;
      font-size: 20px;
      color: #007bff;
    }
    .card p {
      margin-top: 8px;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>
  <div class="header">
    <h2>Selamat datang, 
      <?php echo ($role == "admin") ? $_SESSION['email'] : $_SESSION['nama']; ?>
    </h2>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <div class="grid">
    <!-- Card Mahasiswa -->
    <a href="crud_mahasiswa.php" class="card">
      <h3>📚 Mahasiswa</h3>
      <p>Kelola data mahasiswa</p>
    </a>

    <!-- Card Dosen -->
    <a href="crud_dosen.php" class="card">
      <h3>👨‍🏫 Dosen</h3>
      <p>Lihat data dosen</p>
    </a>

    <!-- Card Admin -->
    <?php if ($role == "admin") { ?>
    <a href="crud_admin.php" class="card">
      <h3>🛠️ Admin</h3>
      <p>Kelola akun admin</p>
    </a>
    <?php } ?>
  </div>
</body>
</html>
