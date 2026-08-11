<?php
$conn = mysqli_connect("localhost", "root", "", "undangan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>