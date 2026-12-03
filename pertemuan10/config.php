
<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "web1_pertemuan09_tugas_kedua_nursyahputri_25012037_main"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

session_start();
?>