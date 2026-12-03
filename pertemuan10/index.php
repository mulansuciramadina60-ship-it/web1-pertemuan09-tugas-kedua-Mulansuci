
<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Utama</title>
</head>
<body>

<h2>Data Pelanggan</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?></p>

<a href="pelanggan.php">Kelola Pelanggan</a> |
<a href="logout.php">Logout</a>

</body>
</html>