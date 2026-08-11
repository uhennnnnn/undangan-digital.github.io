<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

/* =========================
   LOAD TABLE TAMU + SEARCH
========================= */
if (isset($_GET['load'])) {

    $no = 1;

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $where = "";

    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $where = "WHERE nama LIKE '%$search%'";
    }

    $queryTamu = mysqli_query(
        $conn,
        "SELECT * FROM tamu $where ORDER BY waktu DESC, id DESC"
    );

    while ($tamu = mysqli_fetch_assoc($queryTamu)) {

        $status = !empty($tamu['waktu'])
            ? "<span class='text-green-400 font-bold'>✅ Hadir</span>"
            : "<span class='text-red-400 font-bold'>❌ Belum</span>";

        $jam = !empty($tamu['waktu'])
            ? date("H:i:s", strtotime($tamu['waktu']))
            : "-";

        $bawaan = !empty($tamu['bawaan'])
            ? htmlspecialchars($tamu['bawaan'])
            : "-";
        // status hadir //
        if (($tamu['status_kirim'] ?? '') == 'terkirim') {
            $waStatus = "<span class='text-green-400 font-bold'>📱 Terkirim</span>";
        } else {
            $waStatus = "<span class='text-yellow-400 font-bold'>⏳ Pending</span>";
        }
        echo "
<tr class='border-b border-white/10 hover:bg-white/5'>
    <td class='p-3'>{$no}</td>
    <td class='p-3'>" . htmlspecialchars($tamu['nama']) . "</td>
    <td class='p-3'>" . htmlspecialchars($tamu['alamat']) . "</td>
    <td class='p-3'>{$bawaan}</td>

    <td class='p-3'>{$status}</td>

    <td class='p-3'>{$waStatus}</td>

    <td class='p-3'>{$jam}</td>

    <td class='p-3 flex gap-2'>

    <button
onclick='editBawaan(
    {$tamu["id"]},
    " . json_encode($tamu["nama"]) . ",
    " . json_encode($tamu["bawaan"]) . "
)'
class='bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded'>
🎁 Bawaan
</button>

<button
onclick='hapusTamu({$tamu["id"]})'
class='bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded'>
🗑 Hapus
</button>
</td>
        
    
</tr>
";
        $no++;
    }
    exit;
}
/* =========================
   HAPUS SEMUA TAMU
========================= */
if (isset($_GET['hapus_semua'])) {

    mysqli_query($conn, "TRUNCATE TABLE tamu");

    echo "ok";
    exit;
}
/* =========================
   LOAD DATA TAMU TABEL
========================= */
if (isset($_GET['cards'])) {

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $where = '';

    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $where = "WHERE nama LIKE '%$search%' 
                  OR alamat LIKE '%$search%'
                  OR wa LIKE '%$search%'";
    }

    $queryCard = mysqli_query(
        $conn,
        "SELECT * FROM tamu $where ORDER BY id DESC"
    );

    while ($card = mysqli_fetch_assoc($queryCard)) {

        $nama = htmlspecialchars($card['nama']);
        $alamat = htmlspecialchars($card['alamat']);
        $wa = htmlspecialchars($card['wa'] ?? '-');
        $bawaan = htmlspecialchars($card['bawaan'] ?? '-');
        $qr = urlencode($card['qr_code']);

        echo "
      <tr class='border-b border-white/10 hover:bg-white/5 transition h-16'>

            <td class='p-3'>
                <div class='font-semibold text-white'>
                    {$nama}
                </div>
            </td>

            <td class='p-3 text-gray-300'>
                {$alamat}
            </td>

            <td class='p-3 text-gray-300'>
                {$wa}
            </td>

            <td class='p-3 text-gray-300'>
                {$bawaan}
            </td>

            <td class='p-3 text-center'>

    <button
    onclick='showQR({$card['id']})'
    class='bg-indigo-500 hover:bg-indigo-600 px-4 py-2 rounded-lg'>
        Lihat QR
    </button>

    <div id='qr-{$card['id']}'
    class='hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center'>

        <div class='bg-slate-900 p-5 rounded-2xl'>

            <img
            src='https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={$qr}'
            class='rounded-xl'>

            <button
            onclick='showQR({$card['id']})'
            class='mt-3 w-full bg-red-500 p-3 rounded-xl'>
                Tutup
            </button>

        </div>

    </div>

</td>

            <td class='p-3'>

                <button
                onclick='openDeletePopup({$card['id']})'
                class='bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg text-sm'>
                    Hapus
                </button>

            </td>

        </tr>
        ";
    }

    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Undangan</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 min-h-screen text-white">

    <!-- CLOCK -->
    <div id="clockBox" class="fixed top-4 right-6 z-50">

        <div class="bg-white/10 backdrop-blur-xl border border-white/10 shadow-lg px-6 py-3 rounded-2xl text-right">

            <p class="text-xs text-gray-300">Waktu Sekarang</p>

            <div class="flex items-center gap-2">
                <span class="text-cyan-300 text-xl">⏰</span>
                <span id="clock" class="text-cyan-300 font-bold text-lg tracking-wide"></span>
            </div>

        </div>

    </div>

    <!-- SIDEBAR -->
    <aside class="fixed left-0 top-0 h-screen w-64 bg-white/10 backdrop-blur-xl border-r border-white/10 p-6">

        <h1 class="text-3xl font-bold mb-8">
            Undangan Digital
        </h1>

        <nav class="space-y-3">

            <!-- DASHBOARD -->
            <button onclick="showMenu('dashboard')"
                class="w-full text-left px-4 py-3 rounded-2xl bg-white/10 hover:bg-indigo-500 transition">

                📊 Dashboard

            </button>

            <!-- DATA TAMU -->
            <button onclick="showMenu('tamu')"
                class="w-full text-left px-4 py-3 rounded-2xl bg-white/10 hover:bg-indigo-500 transition">

                👥 Data Tamu

            </button>

            <!-- TAMBAH TAMU -->
            <button onclick="showMenu('tambah')"
                class="w-full text-left px-4 py-3 rounded-2xl bg-white/10 hover:bg-indigo-500 transition">

                ➕ Tambah Tamu

            </button>

            <!-- ================= MENU EXPORT IMPORT ================= -->
            <div class="space-y-3 mt-6">

                <!-- TITLE -->
                <div class="text-gray-300 text-sm px-2 font-semibold">
                    Laporan data & Import tamu
                </div>

                <!-- SELECT EXPORT -->
                <div class="relative">

                    <select id="exportType"
                        class="w-full px-4 py-3 rounded-2xl bg-white/10 border border-white/10 text-white outline-none backdrop-blur-xl">

                        <option value="excel" class="text-black">
                            📊 Excel
                        </option>

                        <option value="word" class="text-black">
                            📝 Word
                        </option>

                    </select>

                </div>

                <!-- BUTTON EXPORT -->
                <button onclick="exportLaporan()"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-500 hover:bg-blue-600 transition-all duration-300 shadow-lg hover:scale-[1.02]">

                    <span class="text-lg">📥</span>

                    <span class="font-semibold">
                        Export kehadiran
                    </span>

                </button>

                <!-- BUTTON IMPORT -->
                <div class="mt-4 space-y-3">

                    <button onclick="openImportModal()"
                        class="px-5 py-3 rounded-2xl bg-green-500 hover:bg-green-600 text-white">

                        <i class="fa-solid fa-file-import mr-2"></i>
                        Import Data Tamu

                    </button>

                    <a href="#" onclick="konfirmasiKirim()" class="flex items-center justify-center gap-3 px-4 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
                        🚀 Kirim Undangan
                    </a>

                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                    <script>
                        function konfirmasiKirim() {

                            Swal.fire({
                                title: 'Kirim Undangan?',
                                text: 'Semua tamu dengan status pending akan dikirimi undangan WhatsApp.',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonColor: '#10b981',
                                cancelButtonColor: '#ef4444',
                                confirmButtonText: 'Ya, Kirim Sekarang',
                                cancelButtonText: 'Batal'
                            }).then((result) => {

                                if (result.isConfirmed) {

                                    Swal.fire({
                                        title: 'Mengirim Undangan...',
                                        html: 'Mohon tunggu sebentar',
                                        allowOutsideClick: false,
                                        didOpen: () => {
                                            Swal.showLoading();
                                        }
                                    });

                                    setTimeout(() => {
                                        window.location.href = 'kirim_massal.php';
                                    }, 1000);

                                }

                            });

                        }
                    </script>

                </div>

            </div>

        </nav>

        <!-- LOGOUT -->
        <div class="mt-8">

            <a href="logout.php" class="block text-center px-4 py-3 rounded-2xl bg-red-500 hover:bg-red-600 transition">

                🚪 Logout

            </a>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="ml-64 p-8 w-[calc(100%-16rem)]">

        <!-- DASHBOARD -->
        <section id="dashboard" class="menu">

            <!-- SEARCH -->
            <div class="mb-4 flex gap-3">

                <!-- SCAN INPUT -->
                <input type="text" id="scanInput" placeholder="📷 Scan QR / Barcode..."
                    class="w-full p-3 bg-white/10 rounded-xl outline-none" autofocus>
                <!-- SEARCH -->
                <input type="text" id="searchInput" onkeyup="loadTamuTable()" placeholder="🔎 Cari nama tamu..."
                    class="w-full p-3 bg-white/10 rounded-xl outline-none">



            </div>

            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Bawaan</th>
                        <th>Status</th>
                        <th>WA</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTamu"></tbody>
            </table>

        </section>

        <!-- CARD -->
        <section id="tamu" class="menu hidden">

            <div class="bg-white/5 border border-white/10 rounded-3xl p-6">

                <!-- HEADER -->
                <div class="flex justify-between items-center mb-6">

                    <div>
                        <h2 class="text-3xl font-bold">
                            👥 Data Tamu
                        </h2>

                        <p class="text-gray-400 mt-1">
                            Kelola seluruh data tamu undangan
                        </p>
                    </div>

                    <div class="flex gap-3">

                        <input type="text" id="searchCard" placeholder="🔎 Cari nama, alamat atau WA..."
                            onkeyup="loadTamuCards()" class="w-80 p-3 bg-white/10 rounded-xl border border-white/10">

                        <button onclick="hapusSemuaTamu()" class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl">
                            🗑 Hapus Semua
                        </button>

                    </div>

                </div>

                <!-- TABLE -->
                <div class="overflow-auto rounded-2xl">

                    <table class="w-full text-left">

                        <thead class="bg-white/10">

                            <tr>

                                <th class="p-4">Nama</th>
                                <th class="p-4">Alamat</th>
                                <th class="p-4">WA</th>
                                <th class="p-4">Bawaan</th>
                                <th class="p-4 text-center">QR</th>
                                <th class="p-4 text-center">Aksi</th>

                            </tr>

                        </thead>

                        <tbody id="listTamu">

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

        </div>

        <!-- TAMBAH -->
        <section id="tambah" class="menu hidden">

            <form action="simpan_tamu.php" method="POST" class="space-y-3">

                <input name="nama" placeholder="Nama" class="w-full p-3 bg-white/10 rounded-xl">
                <input name="alamat" placeholder="Alamat" class="w-full p-3 bg-white/10 rounded-xl">
                <input name="wa" placeholder="WhatsApp" class="w-full p-3 bg-white/10 rounded-xl">

                <button class="w-full bg-indigo-500 p-3 rounded-xl">Simpan</button>

            </form>

        </section>

    </main>

    <!-- POPUP BAWAAN -->
    <div id="popupBawaan" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center">
        <div class="bg-slate-900 p-6 rounded-2xl w-96">

            <h2 class="text-xl font-bold mb-4">Edit Barang</h2>

            <input type="hidden" id="idTamu">
            <input id="namaTamu" disabled class="w-full p-3 mb-3 bg-white/10 rounded-xl">
            <input id="inputBawaan" class="w-full p-3 mb-4 bg-white/10 rounded-xl">

            <button onclick="saveBawaan()" class="w-full bg-cyan-500 p-3 rounded-xl mb-2">Simpan</button>
            <button onclick="closeBawaanPopup()" class="w-full bg-red-500 p-3 rounded-xl">Batal</button>

        </div>
    </div>

    <!-- POPUP DELETE -->
    <div id="popupHapus" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center">
        <div class="bg-slate-900 p-6 rounded-2xl w-96 text-center">

            <h2 class="text-xl font-bold text-red-400 mb-3">Hapus Data?</h2>

            <input type="hidden" id="hapusId">

            <button onclick="confirmDelete()" class="w-full bg-red-500 p-3 rounded-xl mb-2">Ya Hapus</button>
            <button onclick="closeDeletePopup()" class="w-full bg-gray-600 p-3 rounded-xl">Batal</button>

        </div>
    </div>

    
    <script>
        function scanTamu(id) {
            fetch("scan.php?id=" + id)
                .then(res => res.text())
                .then(res => {

                    if (res.trim() === "success") {
                        alert("✅ Tamu berhasil di-scan!");

                        loadTamuTable();
                        loadTamuCards();

                    } else {
                        alert("❌ Gagal scan tamu");
                    }

                });
        }

        function showMenu(id) {

            document.querySelectorAll('.menu')
                .forEach(e => e.classList.add('hidden'));

            document.getElementById(id)
                .classList.remove('hidden');

            const jam = document.getElementById('clockBox');

            if (id === 'tamu') {
                jam.style.display = 'none';
            } else {
                jam.style.display = 'block';
            }
        }

        /* SEARCH LOAD */
        function loadTamuTable() {
            let keyword = document.getElementById("searchInput")?.value || "";

            fetch('dashboard.php?load=1&search=' + encodeURIComponent(keyword))
                .then(r => r.text())
                .then(d => document.getElementById('dataTamu').innerHTML = d);
        }

        function showQR(id) {

            let qr = document.getElementById('qr-' + id);

            if (qr.classList.contains('hidden')) {
                qr.classList.remove('hidden');
            } else {
                qr.classList.add('hidden');
            }

        }

        /* CARD */
        function loadTamuCards() {

            let keyword =
                document.getElementById('searchCard')?.value || '';

            fetch(
                'dashboard.php?cards=1&search=' +
                encodeURIComponent(keyword)
            )
                .then(r => r.text())
                .then(d => {
                    document.getElementById('listTamu').innerHTML = d;
                });

        }
        function hapusSemuaTamu() {

            Swal.fire({
                title: 'Hapus Semua Data?',
                text: "Ketik HAPUS SEMUA untuk melanjutkan!",
                icon: 'warning',
                input: 'text',
                inputPlaceholder: 'Ketik HAPUS SEMUA',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (!result.isConfirmed) return;

                let kode = result.value;

                switch (kode) {
                    case "HAPUS SEMUA":
                        fetch("dashboard.php?hapus_semua=1")
                            .then(r => r.text())
                            .then(() => {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: 'Semua data tamu berhasil dihapus'
                                });

                                loadTamuTable();
                                loadTamuCards();
                            });
                        break;

                    default:
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Kode yang kamu masukkan salah!'
                        });
                        break;
                }
            });
        }

        /* EXPORT */
        function exportLaporan() {
            let type = document.getElementById("exportType").value;
            window.location.href = "export_laporan.php?type=" + type;
        }

        /* DELETE */
        function hapusTamu(id) {
            openDeletePopup(id);
        }

        function openDeletePopup(id) {
            document.getElementById("hapusId").value = id;
            document.getElementById("popupHapus").classList.remove("hidden");
        }

        function closeDeletePopup() {
            document.getElementById("popupHapus").classList.add("hidden");
        }

        function confirmDelete() {
            const id = document.getElementById("hapusId").value;

            fetch("hapus_tamu.php?id=" + id)
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Gagal menghapus data");
                    }
                    return response.text();
                })
                .then(() => {
                    closeDeletePopup();

                    if (typeof loadTamuTable === "function") {
                        loadTamuTable();
                    }

                    if (typeof loadTamuCards === "function") {
                        loadTamuCards();
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert("Gagal menghapus tamu");
                });
        }

        /* BAWAAN */
        function editBawaan(id, nama = "", bawaan = "") {
            openBawaanPopup(id, nama, bawaan);
        }

        function openBawaanPopup(id, nama, bawaan) {
            document.getElementById("idTamu").value = id;
            document.getElementById("namaTamu").value = nama;
            document.getElementById("inputBawaan").value = bawaan || "";

            document.getElementById("popupBawaan").classList.remove("hidden");
        }

        function closeBawaanPopup() {
            document.getElementById("popupBawaan").classList.add("hidden");
        }

        function saveBawaan() {
            const id = document.getElementById("idTamu").value;
            const bawaan = document.getElementById("inputBawaan").value;

            fetch(
                "simpan_bawaan.php?id=" +
                id +
                "&bawaan=" +
                encodeURIComponent(bawaan)
            )
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Gagal menyimpan");
                    }
                    return response.text();
                })
                .then(() => {
                    closeBawaanPopup();

                    if (typeof loadTamuTable === "function") {
                        loadTamuTable();
                    }

                    if (typeof loadTamuCards === "function") {
                        loadTamuCards();
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert("Gagal menyimpan bawaan");
                });
        }

        /* =========================
           SCAN QR / BARCODE INPUT
        ========================= */
        document.addEventListener("DOMContentLoaded", function () {

            let scanInput = document.getElementById("scanInput");

            if (scanInput) {
                scanInput.addEventListener("keydown", function (e) {
                    if (e.key === "Enter") {

                        let kode = this.value.trim();
                        if (kode === "") return;

                        fetch("scan.php?kode=" + encodeURIComponent(kode))
                            .then(res => res.text())
                            .then(res => {

                                if (res.trim() === "success") {

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Tamu Hadir!',
                                        text: 'Scan berhasil, data tamu sudah dicatat.',
                                        showConfirmButton: false,
                                        timer: 1500,
                                        background: '#0f172a',
                                        color: '#fff',
                                        iconColor: '#22c55e'
                                    });
                                    loadTamuTable();
                                    loadTamuCards();
                                } else {
                                    alert("❌ QR tidak ditemukan / gagal scan");
                                }

                            });

                        this.value = "";
                    }
                });
            }

        });

        /* CLOCK */
        setInterval(() => {
            document.getElementById("clock").innerText = new Date().toLocaleTimeString();
        }, 1000);

        /* INIT */
        loadTamuTable();
        loadTamuCards();
        setInterval(loadTamuTable, 2000);
    </script>

</body>

</html>