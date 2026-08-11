<?php
include 'koneksi.php';

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$message = '';

if(isset($_POST['import'])){

    $success = 0;

    if(
        isset($_FILES['file_excel']) &&
        $_FILES['file_excel']['error'] == 0
    ){

        try{

            $file = $_FILES['file_excel']['tmp_name'];

            $spreadsheet = IOFactory::load($file);

            $sheet = $spreadsheet->getActiveSheet();

            $rows = $sheet->toArray();

            foreach($rows as $index => $row){

                // Skip Header
                if($index == 0){
                    continue;
                }

                $nama   = mysqli_real_escape_string($conn, trim($row[0] ?? ''));
                $alamat = mysqli_real_escape_string($conn, trim($row[1] ?? ''));
                $wa     = mysqli_real_escape_string($conn, trim($row[2] ?? ''));

                if(empty($nama) || empty($wa)){
                    continue;
                }

                // Bersihkan nomor WA
                $wa = preg_replace('/[^0-9]/', '', $wa);

                // Ubah 08xxxx menjadi 628xxxx
                if(substr($wa,0,1) == '0'){
                    $wa = '62' . substr($wa,1);
                }

                // Jika masih 8xxxxx
                if(substr($wa,0,1) == '8'){
                    $wa = '62' . $wa;
                }

                $qr_code = uniqid('TAMU-');

                mysqli_query($conn,"
                    INSERT INTO tamu(
                        nama,
                        alamat,
                        wa,
                        qr_code,
                        waktu,
                        bawaan,
                        status_kirim,
                        waktu_kirim,
                        status_wa
                    )
                    VALUES(
                        '$nama',
                        '$alamat',
                        '$wa',
                        '$qr_code',
                        NULL,
                        NULL,
                        'pending',
                        NULL,
                        'pending'
                    )
                ");

                $success++;
            }

            $message = "
            <script>
            document.addEventListener('DOMContentLoaded', function(){

                Swal.fire({
                    icon: 'success',
                    title: 'Import Berhasil',
                    text: '$success data tamu berhasil diimport',
                    confirmButtonColor: '#22c55e'
                }).then(() => {

                    window.location.href='import_excel.php';

                });

            });
            </script>
            ";

        }catch(Exception $e){

            $message = "
            <script>
            document.addEventListener('DOMContentLoaded', function(){

                Swal.fire({
                    icon: 'error',
                    title: 'Import Gagal',
                    text: '".addslashes($e->getMessage())."'
                });

            });
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Import Excel</title>

<script src="https://cdn.tailwindcss.com"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 flex items-center justify-center p-6">

<?php echo $message; ?>

<div class="w-full max-w-md">

    <a href="dashboard.php"
    class="inline-flex items-center gap-3 mb-6 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 text-white">

        <span>⬅️</span>
        <span>Kembali ke Dashboard</span>

    </a>

    <div class="bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl p-8">

        <div class="text-center mb-8">

            <div class="w-20 h-20 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-4">

                <i class="fa-solid fa-file-import text-3xl text-green-300"></i>

            </div>

            <h1 class="text-3xl font-bold text-white">
                Import Data Tamu
            </h1>

            <p class="text-white/60 mt-2">
                Upload file Excel untuk menambahkan data tamu
            </p>

        </div>

        <form method="POST" enctype="multipart/form-data">

            <label class="block text-white mb-3 font-semibold">
                Pilih File Excel
            </label>

            <input
            type="file"
            name="file_excel"
            accept=".xls,.xlsx,.csv"
            required
            class="w-full p-4 rounded-2xl bg-white/10 border border-white/10 text-white
            file:bg-green-500 file:border-0 file:px-4 file:py-2
            file:rounded-xl file:text-white">

            <div class="mt-4 bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4 text-sm text-blue-200">

                <p class="font-semibold mb-2">
                    Format Excel
                </p>

                <ul class="space-y-1 text-white/80">
                    <li>Kolom A = Nama</li>
                    <li>Kolom B = Alamat</li>
                    <li>Kolom C = WhatsApp</li>
                    <li>Baris pertama harus header</li>
                </ul>

            </div>

            <button
            type="submit"
            name="import"
            class="w-full mt-6 py-4 rounded-2xl bg-green-500 hover:bg-green-600 text-white font-semibold">

                <i class="fa-solid fa-upload mr-2"></i>
                Import Sekarang

            </button>

        </form>

    </div>

</div>

</body>
</html>