<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

// hapus mahasiswa
$query = "DELETE FROM mahasiswa WHERE id=$id";
if (mysqli_query($koneksi, $query)) {
    header("Location: crud_mahasiswa.php");
    exit;
} else {
    echo "Gagal menghapus mahasiswa: " . mysqli_error($koneksi);
}
