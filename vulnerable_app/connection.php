<?php
$host = "127.0.0.1";
$user = "lab5_user";
$password = "lab5password";
$db = "lab5";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
