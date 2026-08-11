<?php
include 'koneksi.php';

$id = $_GET['id'] ?? '';
$bawaan = $_GET['bawaan'] ?? '';

$id = (int)$id;
$bawaan = mysqli_real_escape_string($conn, $bawaan);

$_SESSION['notif'] = "Tamu berhasil ditambahkan";
header("Location: dashboard.php");

if ($id > 0) {
    mysqli_query($conn, "UPDATE tamu SET bawaan='$bawaan' WHERE id='$id'");
    echo "success";
} else {
    echo "error";
}
?>