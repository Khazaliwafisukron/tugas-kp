<?php
session_start();
include "koneksi.php";

$message = ""; // variabel untuk menampung pesan

if (isset($_POST['submit'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Cek di tabel mahasiswa
    $sql = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE email='$email'");
    $data = mysqli_fetch_assoc($sql);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = "mahasiswa";

        header("Location: home.php");
        exit();
    }

    // Cek di tabel dosen
    $sql = mysqli_query($koneksi, "SELECT * FROM dosen WHERE email='$email'");
    $data = mysqli_fetch_assoc($sql);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = "dosen";

        header("Location: dashboard.php");
        exit();
    }

    // Cek di tabel admin
    $sql = mysqli_query($koneksi, "SELECT * FROM admin WHERE email='$email'");
    $data = mysqli_fetch_assoc($sql);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['id']   = $data['id'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = "admin";

        header("Location: dashboard.php");
        exit();
    }

    // jika semua gagal
    $message = "<div class='error'>Email atau password salah!</div>";
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>👋🤗 Login 🤗👋</h2>
    
    <!-- tampilkan pesan di atas form -->
    <?php if ($message != "") { echo $message; } ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="submit">Login</button>
    </form>
    <a href="register.php">👉 Belum punya akun? Register sekarang 👈</a>
</div>
