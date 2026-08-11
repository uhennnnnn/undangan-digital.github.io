<?php
include 'koneksi.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'excel';

function getData($conn){
    return mysqli_query($conn, "
        SELECT * FROM tamu
        ORDER BY id DESC
    ");
}

/* ===============================
   EXPORT EXCEL
================================ */

if ($type == "excel") {

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_tamu.xls");

    $query = getData($conn);

    echo "
    <h2>Laporan Data Tamu</h2>

    <table border='1' cellpadding='8'>
        <tr style='background:#4f46e5;color:white;'>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Bawaan</th>
            <th>Status</th>
            <th>Waktu</th>
        </tr>
    ";

    $no = 1;

    while ($row = mysqli_fetch_assoc($query)) {

        $status = !empty($row['waktu']) ? "Hadir" : "Belum";

        echo "
        <tr>
            <td>$no</td>
            <td>{$row['nama']}</td>
            <td>{$row['alamat']}</td>
            <td>{$row['bawaan']}</td>
            <td>$status</td>
            <td>{$row['waktu']}</td>
        </tr>
        ";

        $no++;
    }

    echo "</table>";
    exit;
}

/* ===============================
   EXPORT WORD
================================ */

if ($type == "word") {

    header("Content-Type: application/vnd.ms-word");
    header("Content-Disposition: attachment; filename=laporan_tamu.doc");

    $query = getData($conn);

    echo "
    <h2>Laporan Data Tamu</h2>

    <table border='1' cellpadding='8'>
        <tr style='background:#4f46e5;color:white;'>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Bawaan</th>
            <th>Status</th>
            <th>Waktu</th>
        </tr>
    ";

    $no = 1;

    while ($row = mysqli_fetch_assoc($query)) {

        $status = !empty($row['waktu']) ? "Hadir" : "Belum";

        echo "
        <tr>
            <td>$no</td>
            <td>{$row['nama']}</td>
            <td>{$row['alamat']}</td>
            <td>{$row['bawaan']}</td>
            <td>$status</td>
            <td>{$row['waktu']}</td>
        </tr>
        ";

        $no++;
    }

    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Export Laporan</title>

<!-- TAILWIND -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- FONT AWESOME -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<div class="w-full max-w-sm">

    <label class="block text-white mb-3 font-semibold">
        Laporan Tamu
    </label>

    <!-- CUSTOM SELECT -->
    <div class="relative">

        <select
        name="type"
        class="custom-select">

            <option value="excel">
                📊 Excel
            </option>

            <option value="word">
                📝 Word
            </option>

        </select>

        <i class="fa-solid fa-chevron-down select-icon"></i>

    </div>

</div>

<style>

/* SELECT */

.custom-select{

    width:100%;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.12);

    color:white;

    padding:15px 20px;

    border-radius:20px;

    outline:none;

    font-size:16px;

    font-weight:500;

    appearance:none;

    cursor:pointer;

    transition:0.3s;

    backdrop-filter:blur(10px);

    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

/* HOVER */

.custom-select:hover{

    border-color:#6366f1;

    background:rgba(99,102,241,0.12);
}

/* FOCUS */

.custom-select:focus{

    border-color:#818cf8;

    box-shadow:
    0 0 0 4px rgba(99,102,241,0.2),
    0 10px 30px rgba(99,102,241,0.2);
}

/* OPTION */

.custom-select option{

    background:#312e81;

    color:white;

    font-size:15px;

    padding:14px;
}

/* ICON */

.select-icon{

    position:absolute;

    right:18px;

    top:50%;

    transform:translateY(-50%);

    color:#e2e8f0;

    pointer-events:none;
}

</style>

/* SELECT */

.select-wrapper{

    position:relative;
}

.export-select{

    width:100%;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.12);

    color:white;

    padding:15px 20px;

    border-radius:20px;

    outline:none;

    font-size:15px;

    font-weight:500;

    backdrop-filter:blur(12px);

    transition:0.3s;

    appearance:none;

    cursor:pointer;

    box-shadow:0 8px 25px rgba(0,0,0,0.25);
}

/* HOVER */

.export-select:hover{

    border-color:#6366f1;

    background:rgba(99,102,241,0.15);
}

/* FOCUS */

.export-select:focus{

    border-color:#818cf8;

    box-shadow:
    0 0 0 4px rgba(99,102,241,0.25),
    0 10px 30px rgba(99,102,241,0.25);
}

/* OPTION */

.export-select option{

    background:#1e293b;

    color:white;

    padding:12px;
}

/* ICON */

.select-wrapper i{

    position:absolute;

    right:18px;

    top:50%;

    transform:translateY(-50%);

    color:#cbd5e1;

    pointer-events:none;

    font-size:14px;
}

</style>

</body>
</html>