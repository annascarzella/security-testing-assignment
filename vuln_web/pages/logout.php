<?php
session_start();
$conn = new PDO("sqlite:/tmp/users.db");

if (isset($_COOKIE['quicknotes_auth'])) {
    $token = $_COOKIE['quicknotes_auth'];
    $conn->exec("DELETE FROM sessions WHERE token = '$token'");
    setcookie("quicknotes_auth", "", time() - 3600, "/");
}

session_destroy();
header("Location: index.php");
exit;
