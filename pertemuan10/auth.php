
<?php
require_once "config.php";

if (!isset($_SESSION['id_login'])) {
    header("Location: login.php");
    exit;
}
?>