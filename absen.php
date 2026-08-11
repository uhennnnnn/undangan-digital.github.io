<?php
include 'koneksi.php';

header('Content-Type: application/json');

$kode = $_GET['kode'] ?? '';

if ($kode == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Kode kosong"
    ]);
    exit;
}

/* 🔍 cek data tamu */
$query = mysqli_query($conn, "SELECT * FROM tamu WHERE qr_code = '$kode'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Tamu tidak ditemukan"
    ]);
    exit;
}

/* ⚠️ update hadir */
$update = mysqli_query($conn, "
    UPDATE tamu 
    SET waktu = NOW() 
    WHERE id = '{$data['id']}'
");

if (!$update) {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal update database"
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "nama" => $data['nama'],
    "waktu" => date("H:i:s")
]);
?>