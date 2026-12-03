
<?php
require_once "auth.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$nama = "";
$alamat = "";
$no_hp = "";
$id_jenis = "";

// Ambil data jika edit
if ($id > 0) {
    $hasil = mysqli_query(
        $conn,
        "SELECT * FROM pelanggan WHERE id_pelanggan=$id"
    );

    $row = mysqli_fetch_assoc($hasil);

    if (!$row) {
        die("Data tidak ditemukan");
    }

    $nama = $row['nama_pelanggan'];
    $alamat = $row['alamat'];
    $no_hp = $row['no_handphone'];
    $id_jenis = $row['id_jenis'];
}

// Simpan data
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_pelanggan'];
    $id_jenis = (int) $_POST['id_jenis'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_handphone'];

    if ($id > 0) {
        $sql = mysqli_prepare(
            $conn,
            "UPDATE pelanggan SET
             nama_pelanggan=?,
             id_jenis=?,
             alamat=?,
             no_handphone=?
             WHERE id_pelanggan=?"
        );

        mysqli_stmt_bind_param(
            $sql, "sissi",
            $nama, $id_jenis, $alamat, $no_hp, $id
        );

    } else {
        $sql = mysqli_prepare(
            $conn,
            "INSERT INTO pelanggan
             (nama_pelanggan, id_jenis, alamat, no_handphone)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $sql, "siss",
            $nama, $id_jenis, $alamat, $no_hp
        );
    }

    mysqli_stmt_execute($sql);

    header("Location: pelanggan.php");
    exit;
}

// Ambil jenis pelanggan
$jenis = mysqli_query(
    $conn,
    "SELECT * FROM jenis_pelanggan"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Pelanggan</title>
</head>

<body style="font-family:Arial; background:#f2f2f2; padding:25px;">

<h2>Form Pelanggan</h2>

<form method="POST">

    <input type="text"
           name="nama_pelanggan"
           placeholder="Nama Pelanggan"
           value="<?= htmlspecialchars($nama) ?>"
           required>
    <br><br>

    <select name="id_jenis" required>
        <option value="">Pilih Jenis Pelanggan</option>

        <?php while ($j = mysqli_fetch_assoc($jenis)) { ?>

        <option value="<?= $j['id_jenis'] ?>"
            <?= $id_jenis == $j['id_jenis'] ? 'selected' : '' ?>>

            <?= htmlspecialchars($j['jenis']) ?>

        </option>

        <?php } ?>
    </select>

    <br><br>

    <textarea name="alamat"
              placeholder="Alamat"
              required><?= htmlspecialchars($alamat) ?></textarea>

    <br><br>

    <input type="text"
           name="no_handphone"
           placeholder="No Handphone"
           value="<?= htmlspecialchars($no_hp) ?>"
           required>

    <br><br>

    <button type="submit" name="simpan"
            style="background:#4CAF50;color:white;padding:10px;border:none;">
        Simpan
    </button>

</form>

<br>

<a href="pelanggan.php">Kembali</a>

</body>
</html>