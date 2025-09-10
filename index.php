<?php
session_start();
include "koneksi.php";

$message = ""; // variabel untuk menampung pesan

if (isset($_POST['submit'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($sql);

    if ($data) {
        // verifikasi password hash
        if (password_verify($password, $data['password'])) {
            $_SESSION['id']   = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            header("Location: dashboard.php");
            $message = "<div class='success'>Login berhasil! Selamat datang, " . $_SESSION['nama'] . "</div>";
        } else {
            $message = "<div class='error'>Password salah!</div>";
        }
    } else {
        $message = "<div class='error'>Email tidak ditemukan!</div>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>👋🤗Login🤗👋</h2>
    
    <!-- tampilkan pesan di atas form -->
    <?php if ($message != "") { echo $message; } ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="submit">Login</button>
    </form>
    <a href="register.php">👉Belum punya akun? Register sekarang👈</a>
</div>
