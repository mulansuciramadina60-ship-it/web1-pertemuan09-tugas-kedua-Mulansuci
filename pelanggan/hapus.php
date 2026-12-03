<?php

// Memeriksa apakah pengguna sudah login
require_once __DIR__ . '/../auth.php';

// Menghubungkan database
require_once __DIR__ . '/../config.php';

// Memeriksa ID pelanggan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Menghapus data pelanggan
$hapus = mysqli_query(
    $con,
    "DELETE FROM pelanggan WHERE id_pelanggan = '$id'"
);

// Memeriksa hasil penghapusan
if ($hapus) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($con);
}

?>