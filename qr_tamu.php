<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$tamu = mysqli_fetch_assoc($data);
?>

<h2><?= $tamu['nama'] ?></h2>

<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= $tamu['qr_code'] ?>">