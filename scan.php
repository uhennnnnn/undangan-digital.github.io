<?php
include 'koneksi.php';

$kode = $_GET['kode'] ?? '';

if ($kode == '') {
    exit("error");
}

$cek = mysqli_query($conn, "SELECT * FROM tamu WHERE qr_code='$kode'");

if (mysqli_num_rows($cek) == 0) {
    exit("error");
}

$data = mysqli_fetch_assoc($cek);
$id = $data['id'];

$update = mysqli_query($conn, "
    UPDATE tamu 
    SET waktu = NOW() 
    WHERE id = $id
");

echo $update ? "success" : "error";