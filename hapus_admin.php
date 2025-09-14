<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

// hapus admin
$query = "DELETE FROM admin WHERE id=$id";
if (mysqli_query($koneksi, $query)) {
    header("Location: crud_admin.php");
    exit;
} else {
    echo "Gagal menghapus admin: " . mysqli_error($koneksi);
}
