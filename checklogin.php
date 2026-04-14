<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, 
    "SELECT * FROM users WHERE username='$username' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['admin'] = $username;
    header("Location: index.php");
} else {
    echo "Login gagal!";
}
?>