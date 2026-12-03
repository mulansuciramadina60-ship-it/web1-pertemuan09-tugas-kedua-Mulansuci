<?php
// Memeriksa login pengguna
require_once __DIR__ . '/../auth.php';

// Menghubungkan database
require_once __DIR__ . '/../config.php';

// Mengambil ID pelanggan
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Mengambil data pelanggan
$query = mysqli_query($con, "
    SELECT * FROM pelanggan
    WHERE id_pelanggan = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data pelanggan tidak ditemukan!";
    exit;
}

// Mengambil jenis pelanggan
$jenis = mysqli_query($con, "
    SELECT * FROM jenis_pelanggan
");

// Proses update data
if (isset($_POST['update'])) {

    $id_jenis = (int) $_POST['id_jenis'];
    $nama = mysqli_real_escape_string($con, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($con, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($con, $_POST['no_handphone']);

    $update = mysqli_query($con, "
        UPDATE pelanggan SET
        id_jenis = '$id_jenis',
        nama_pelanggan = '$nama',
        alamat = '$alamat',
        no_handphone = '$no_hp'
        WHERE id_pelanggan = '$id'
    ");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
</head>
<body>

<h2>Edit Pelanggan</h2>

<form method="POST">

    <label>Jenis Pelanggan</label><br>

    <select name="id_jenis" required>
        <?php while ($j = mysqli_fetch_assoc($jenis)) { ?>
            <option value="<?= $j['id_jenis']; ?>"
                <?= $j['id_jenis'] == $data['id_jenis'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($j['jenis']); ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Nama Pelanggan</label><br>
    <input type="text"
        name="nama_pelanggan"
        value="<?= htmlspecialchars($data['nama_pelanggan']); ?>"
        required>

    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required><?= htmlspecialchars($data['alamat']); ?></textarea>

    <br><br>

    <label>No Handphone</label><br>
    <input type="text"
        name="no_handphone"
        value="<?= htmlspecialchars($data['no_handphone']); ?>"
        required>

    <br><br>

    <button type="submit" name="update">Update</button>

    <a href="index.php">Kembali</a>

</form>

</body>
</html>