<?php
include 'koneksi.php';

$token = "rafHoWYAzFXchfG4E16G";

$query = mysqli_query($conn,"
SELECT *
FROM tamu
WHERE status_kirim='pending'
");

$berhasil = 0;
$gagal = 0;

while($tamu = mysqli_fetch_assoc($query)){

    $id   = $tamu['id'];
    $nama = $tamu['nama'];
    $wa   = trim($tamu['wa']);
    $kode = $tamu['qr_code'];

    if(empty($wa)){
        continue;
    }

    // Bersihkan nomor
    $wa = preg_replace('/[^0-9]/', '', $wa);

    if(substr($wa,0,1) == '0'){
        $wa = '62'.substr($wa,1);
    }

    if(substr($wa,0,1) == '8'){
        $wa = '62'.$wa;
    }

    // Link undangan
    $link = "http://localhost/undangan/invite.php?kode=".$kode;

    $pesan = "🎉 UNDANGAN RESMI 🎉

Halo $nama,

Kami mengundang Anda untuk hadir pada acara kami.

📌 Silakan buka undangan:
$link

Terima kasih 🙏";

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'target' => $wa,
            'message' => $pesan,
            'countryCode' => '62'
        ],
        CURLOPT_HTTPHEADER => [
            "Authorization: $token"
        ]
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);

    curl_close($curl);

    if($error){

        mysqli_query($conn,"
        UPDATE tamu
        SET status_kirim='gagal'
        WHERE id='$id'
        ");

        $gagal++;

        continue;
    }

    $result = json_decode($response, true);

    if(
        isset($result['status']) &&
        $result['status'] == true
    ){

        mysqli_query($conn,"
        UPDATE tamu
        SET
            status_kirim='terkirim',
            status_wa='terkirim',
            waktu_kirim=NOW()
        WHERE id='$id'
        ");

        $berhasil++;

    }else{

        mysqli_query($conn,"
        UPDATE tamu
        SET status_kirim='gagal'
        WHERE id='$id'
        ");

        $gagal++;
    }

    sleep(1);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kirim Undangan Massal</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Pengiriman Selesai',
    html: `
        Berhasil: <b><?= $berhasil ?></b><br>
        Gagal: <b><?= $gagal ?></b>
    `,
    confirmButtonText: 'Kembali Dashboard'
}).then(() => {

    window.location.href = 'dashboard.php';

});

</script>

</body>
</html>