<?php
include "koneksi.php";

$message = ""; // untuk menampung pesan

if (isset($_POST['submit'])) {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // hash password dengan bcrypt
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // cek apakah email sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $message = "<div class='error'>Email sudah terdaftar!</div>";
    } else {
        $sql = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$hashed_password')";
        if (mysqli_query($koneksi, $sql)) {
            $message = "<div class='success'>Registrasi berhasil! <a href='index.php'>Login sekarang</a></div>";
        } else {
            $message = "<div class='error'>Error: " . mysqli_error($koneksi) . "</div>";
        }
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>👋Register👋</h2>
    
    <!-- pesan ditampilkan di bawah judul -->
    <?php if ($message != "") { echo $message; } ?>

    <form method="post">
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="submit">Register</button>
    </form>
    <a href="index.php">👉Sudah punya akun? Login sekarang</a>
</div>
