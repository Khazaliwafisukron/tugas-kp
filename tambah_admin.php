<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") { header("Location: login.php"); exit; }
include "koneksi.php";

if (isset($_POST['submit'])) {
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO admin (email, password) VALUES ('$email','$password')";
    if (mysqli_query($koneksi, $sql)) { header("Location: crud_admin.php"); exit; }
    else $error = "Gagal: " . mysqli_error($koneksi);
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Tambah Admin</title>
<style>body{font-family:Arial;background:#f4f6f9;padding:20px}.card{max-width:400px;margin:auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,.1)}input,button{width:100%;padding:10px;margin:8px 0;border-radius:6px}button{border:none;background:#007bff;color:#fff;cursor:pointer}a{text-decoration:none;display:block;text-align:center;margin-top:10px;color:#007bff}</style>
</head>
<body>
<div class="card">
<h2>Tambah Admin</h2>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="submit">Simpan</button>
</form>
<a href="crud_admin.php">⬅ Kembali</a>
</div>
</body>
</html>
