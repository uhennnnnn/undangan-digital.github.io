
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

if (!isset($_FILES['file_excel']) || $_FILES['file_excel']['error'] != 0) {
    die("❌ File CSV tidak ditemukan!");
}

$file = fopen($_FILES['file_excel']['tmp_name'], "r");

if (!$file) {
    die("❌ Gagal membuka file CSV!");
}

// Skip header
fgetcsv($file);

$berhasil = 0;
$gagal = 0;

// TOKEN FONNTE
$token = "ISI_TOKEN_FONNTE_KAMU";

while (($row = fgetcsv($file, 1000, ",")) !== FALSE) {

    $nama   = trim($row[0] ?? '');
    $alamat = trim($row[1] ?? '');
    $wa     = trim($row[2] ?? '');

    if ($nama == '' || $wa == '') {
        continue;
    }

    // Bersihkan nomor WA
    $wa = preg_replace('/[^0-9]/', '', $wa);

    if (substr($wa, 0, 1) == "0") {
        $wa = "62" . substr($wa, 1);
    }

    // Cek apakah nomor sudah ada
    $cek = mysqli_query($conn,
        "SELECT id FROM tamu WHERE wa='$wa' LIMIT 1"
    );

    if(mysqli_num_rows($cek) > 0){
        continue;
    }

    // QR unik
    $qr_code = md5(uniqid() . $nama);

    // Simpan ke database
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO tamu
        (nama, alamat, wa, bawaan, qr_code)
        VALUES (?, ?, ?, '', ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nama,
        $alamat,
        $wa,
        $qr_code
    );

    if(mysqli_stmt_execute($stmt)){

        $link =
        "http://localhost/undangan/cover.php?kode=".$qr_code;

        $pesan = "💌 UNDANGAN RESMI\n\n";
        $pesan .= "Halo $nama 👋\n\n";
        $pesan .= "Kami mengundang Anda untuk hadir pada acara kami.\n\n";
        $pesan .= "📍 Buka Undangan:\n";
        $pesan .= $link . "\n\n";
        $pesan .= "Terima kasih 🙏";

        // Kirim WA otomatis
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

        curl_exec($curl);
        curl_close($curl);

        $berhasil++;

    } else {

        $gagal++;

    }
}

fclose($file);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Import Selesai</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.card{
    background:#1e293b;
    padding:30px;
    border-radius:20px;
    width:400px;
    text-align:center;
}

.success{
    color:#22c55e;
    font-size:20px;
}

.failed{
    color:#ef4444;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:10px;
}
</style>

</head>
<body>

<div class="card">

    <h2>✅ Import Data Selesai</h2>

    <p class="success">
        Berhasil : <?= $berhasil ?>
    </p>

    <p class="failed">
        Gagal : <?= $gagal ?>
    </p>

    <a href="dashboard.php" class="btn">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>

