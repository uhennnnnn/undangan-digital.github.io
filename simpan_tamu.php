<?php
session_start();
include 'koneksi.php';

/*
=========================================
FILE : simpan_tamu.php
FITUR:
- Simpan tamu ke database
- Generate kode QR
- Redirect otomatis ke WhatsApp
=========================================
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama   = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $wa     = trim($_POST['wa']); // input nomor WA

    if ($nama == '' || $alamat == '' || $wa == '') {
        echo "<script>alert('Data belum lengkap!');window.history.back();</script>";
        exit;
    }

    // Ubah nomor ke format 62
    $wa = preg_replace('/[^0-9]/', '', $wa);

    if (substr($wa, 0, 1) == '0') {
        $wa = '62' . substr($wa, 1);
    }

    // Generate kode unik QR
    $qr_code = $nama;

    // Simpan ke database
    $sql = "INSERT INTO tamu (nama, alamat, wa, qr_code) 
            VALUES ('$nama','$alamat','$wa','$qr_code')";

    if (mysqli_query($conn, $sql)) {

        // Link QR
        $link_qr = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . $qr_code;

        // Link halaman undangan
        $link_undangan = "http://localhost/undangan/invite.php?kode=" . $qr_code;

        // Pesan WA
        $pesan = "🎉 *Undangan Resmi* 🎉%0A%0A";
        $pesan .= "Halo *$nama*%0A";
        $pesan .= "Kami mengundang Anda untuk hadir di acara kami.%0A%0A";
        $pesan .= "✨ Buka Undangan Premium:%0A$link_undangan%0A%0A";
        $pesan .= "Terima kasih 🙏";

        // Redirect ke WhatsApp
        header("Location: https://wa.me/$wa?text=$pesan");
        exit;

    } else {
        echo "Gagal simpan data!";
    }

} else {
    header("Location: dashboard.php");
    exit;
}
?>