
<?php
require_once "config.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = mysqli_prepare(
        $conn,
        "SELECT * FROM login WHERE username = ?"
    );
    mysqli_stmt_bind_param($sql, "s", $username);
    mysqli_stmt_execute($sql);

    $result = mysqli_stmt_get_result($sql);
    $data = mysqli_fetch_assoc($result);

    if ($data && password_verify($password, $data['password_hash'])) {
        $_SESSION['id_login'] = $data['id_login'];
        $_SESSION['username'] = $data['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<p style="color:red"><?= $error ?></p>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Masuk</button>
</form>

</body>
</html>