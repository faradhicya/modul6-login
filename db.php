<?php
$conn = mysqli_connect("localhost", "root", "", "modul6");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>