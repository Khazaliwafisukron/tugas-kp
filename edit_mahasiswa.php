<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") { header("Location: login.php"); exit; }
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id"));

if (isset($_POST['submit'])) {
    $nama  = $_POST['nama'];
    $nim   = $_POST['nim'];
    $email = $_POST['email'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim', email='$email', password='$password' WHERE id=$id";
    } else {
        $sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim', email='$email' WHERE id=$id";
    }

    if (mysqli_query($koneksi, $sql)) {
        header("Location: crud_mahasiswa.php"); exit;
    } else {
        $error = "Gagal update: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Mahasiswa</title>
<style>
body { font-family: Arial; background:#f4f6f9; padding:20px; }
.card { max-width:400px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,.1);}
input,button { width:100%; padding:10px; margin:8px 0; border-radius:6px; }
button { border:none; background:#28a745; color:#fff; cursor:pointer; }
a { text-decoration:none; display:block; text-align:center; margin-top:10px; color:#007bff;}
</style>
</head>
<body>
<div class="card">
  <h2>Edit Mahasiswa</h2>
  <?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
  <form method="post">
    <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
    <input type="text" name="nim" value="<?= $data['nim'] ?>" required>
    <input type="email" name="email" value="<?= $data['email'] ?>" required>
    <input type="password" name="password" placeholder="Password baru (kosongkan jika tidak ganti)">
    <button type="submit" name="submit">Update</button>
  </form>
  <a href="crud_mahasiswa.php">⬅ Kembali</a>
</div>
</body>
</html>
