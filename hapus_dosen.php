<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

// hapus dosen
$query = "DELETE FROM dosen WHERE id=$id";
if (mysqli_query($koneksi, $query)) {
    header("Location: crud_dosen.php");
    exit;
} else {
    echo "Gagal menghapus dosen: " . mysqli_error($koneksi);
}
