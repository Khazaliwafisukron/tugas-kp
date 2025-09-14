<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// ambil data dari tabel admin
$result = mysqli_query($koneksi, "SELECT * FROM admin");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
    h2 { margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #007bff; color: white; }
    a.btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; color: white; }
    .add { background: #28a745; }
    .edit { background: #ffc107; }
    .delete { background: #dc3545; }
    .back { display:inline-block; margin-bottom:15px; background:#6c757d; }
  </style>
</head>
<body>
  <a href="dashboard.php" class="btn back">⬅ Kembali</a>
  <h2>Data Admin</h2>

  <a href="tambah_admin.php" class="btn add">+ Tambah Admin</a><br><br>

  <table>
    <tr>
      <th>ID</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['email'] ?></td>
      <td>
        <a href="edit_admin.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
        <a href="hapus_admin.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
