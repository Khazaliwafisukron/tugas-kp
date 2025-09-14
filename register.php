<?php
include "koneksi.php";

$message = ""; // untuk menampung pesan

if (isset($_POST['submit'])) {
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // hash password dengan bcrypt
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // cek email / nim unik
    $cek = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE email='$email' OR nim='$nim'");
    if (mysqli_num_rows($cek) > 0) {
        $message = "<div class='error'>Email atau NIM sudah terdaftar!</div>";
    } else {
        $sql = "INSERT INTO mahasiswa (nama, nim, email, password) 
                VALUES ('$nama', '$nim', '$email', '$hashed_password')";
        if (mysqli_query($koneksi, $sql)) {
            $message = "<div class='success'>Registrasi mahasiswa berhasil!</div>";
        } else {
            $message = "<div class='error'>Error: " . mysqli_error($koneksi) . "</div>";
        }
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>👋 Register Mahasiswa 👋</h2>
    
    <!-- tampilkan pesan -->
    <?php if ($message != "") { echo $message; } ?>

    <form method="post">
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
        <input type="text" name="nim" placeholder="NIM" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="submit">Register</button>
    </form>
    <a href="index.php">👉 Sudah punya akun? Login sekarang 👈</a>
</div>
