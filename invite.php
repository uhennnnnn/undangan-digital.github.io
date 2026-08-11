
<?php
include 'koneksi.php';

$kode = $_GET['kode'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM tamu WHERE qr_code='$kode' OR MD5(nama)='$kode' LIMIT 1");
$data = mysqli_fetch_assoc($query);

$nama = $data['nama'] ?? 'Tamu Undangan';

$namaPria = "Ahmad Fauzan";
$namaWanita = "Siti Aisyah";

$tampil = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($kode);

$tanggalAcara = "2026-12-25 08:00:00";

$lokasiAcara = "Gedung Serbaguna Al-Hikmah, Bandung";
$linkMaps = "https://maps.google.com/?q=" . urlencode($lokasiAcara);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wedding Invitation</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>

body{
    overflow:hidden;
    min-height:100vh;
    background:url('assets/img/bg.jpg') center center/cover no-repeat;
    position:relative;
}

/* overlay gelap bawah */
body::before{
    content:'';
    position:fixed;
    inset:0;
    background:
    linear-gradient(
        to bottom,
        rgba(255,255,255,.05),
        rgba(0,0,0,.85)
    );
    z-index:-1;
}

/* efek blur premium */
.glass{
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.15);
    box-shadow:
        0 10px 40px rgba(0,0,0,.25);
}

/* animasi muncul */
.slide{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%, -45%) scale(0.98);
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    will-change: transform, opacity;
    transition:all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
}

.slide.active{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
    transform:translate(-50%, -50%) scale(1);
}

@keyframes fadeScale{
    from{
        opacity:0;
        transform:translateY(20px) scale(.95);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

/* foto oval seperti screenshot */
.foto-pengantin{
    width:260px;
    height:360px;
    margin:auto;
    overflow:hidden;
    border-radius:150px 150px 40px 40px;
    border:5px solid rgba(255,255,255,.8);
    box-shadow:
        0 15px 40px rgba(0,0,0,.3);
}

.foto-pengantin img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* tombol premium */
#navigation button{
    padding: 10px 18px;
    margin-top: 450px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    transition: 0.3s;
}

#navigation button:hover{
    transform: translateY(-2px);
    background: rgba(255,255,255,0.25);
}
/* nama tamu */
.nama-tamu{
    font-size:2rem;
    font-style:italic;
    font-weight:600;
    text-shadow:
        0 2px 10px rgba(0,0,0,.3);
}

/* tulisan kecil atas */
.wedding-title{
    font-family:cursive;
    font-size:18px;
    opacity:.8;
}

/* efek cahaya belakang foto */
.glow{
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    background:rgba(255,255,255,.25);
    filter:blur(80px);
    z-index:-1;
}

.slide h1,
.slide h2{
    text-shadow:0 2px 20px rgba(0,0,0,.25);
}

.countdown-box{
    display:flex;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
}

.count-item{
    width:75px;
    height:75px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.15);
    backdrop-filter:blur(10px);

    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.count-item div{
    font-size:24px;
    font-weight:bold;
}

.count-item small{
    font-size:12px;
    opacity:.8;
}

.nav-btn{
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    transition:.3s;
}

.nav-btn:hover{
    background:rgba(255,255,255,.2);
    transform:translateY(-2px);
}

#btnOpen{
    background:#47697a;
    transition:.3s;
}

#btnOpen:hover{
    background:#547b8f;
    transform:translateY(-3px);
}

.glass{
    border-radius:30px;
}

#particles{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:-2;
}
</style>
</head>

<body class="min-h-screen flex items-center justify-center text-white p-4">

<canvas id="particles"></canvas>

<div class="w-full max-w-md">



<!-- Slide 1 -->
<div class="slide active glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Welcome
    </p>

    <h2 class="text-4xl font-bold mt-5">
        Selamat Datang
    </h2>

    <div class="w-20 h-[1px] bg-white/30 mx-auto my-6"></div>

    <p class="text-white/80 leading-relaxed">
        Terima kasih atas perhatian dan doa restu yang diberikan.
        Klik tombol di bawah untuk membuka undangan.
    </p>

    <button id="btnOpen"
        class="mt-8 bg-slate-600 hover:bg-slate-700 px-10 py-4 rounded-2xl font-semibold shadow-xl transition duration-300">
        ✉️ Buka Undangan
    </button>

</div>

<!-- Slide 2 -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm tracking-[6px] uppercase text-white/70">
        The Wedding Of
    </p>

    <h1 class="text-5xl font-bold mt-6">
        <?= $namaPria ?>
    </h1>

    <div class="text-2xl my-4 text-white/60">
        &
    </div>

    <h1 class="text-5xl font-bold">
        <?= $namaWanita ?>
    </h1>

    <div class="w-24 h-[1px] bg-white/30 mx-auto my-6"></div>

    <p class="text-white/80 leading-relaxed">
        Dengan memohon rahmat dan ridho Allah SWT,
        kami bermaksud menyelenggarakan acara pernikahan kami.
    </p>

</div>

<!-- Slide 3 -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Kepada Yth.
    </p>

    <h2 class="text-4xl font-semibold mt-6 italic">
        <?= htmlspecialchars($nama) ?>
    </h2>

    <div class="w-20 h-[1px] bg-white/30 mx-auto my-6"></div>

    <p class="text-white/80 leading-relaxed">
    Dengan penuh rasa hormat, kami mengundang Bapak/Ibu/Saudara/i
    untuk hadir dan memberikan doa restu pada hari bahagia kami.
</p>

</div>

<!-- Slide 4 -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Menuju Hari Bahagia
    </p>

    <h2 class="text-3xl font-semibold mt-4">
        Countdown Acara
    </h2>

    <div id="countdown" class="countdown-box mt-8">
        Loading...
    </div>

</div>

<!-- Slide Detail Acara -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Detail Acara
    </p>

    <h2 class="text-3xl font-semibold mt-4">
        Waktu & Tanggal
    </h2>

    <div class="w-20 h-[1px] bg-white/30 mx-auto my-6"></div>

    <div class="text-white/80 leading-relaxed space-y-3">

        <p>
            📅 <b>Tanggal:</b> 25 Desember 2026
        </p>

        <p>
            💍 <b>Akad Nikah:</b> 08.00 WIB
        </p>

        <p>
            🎉 <b>Resepsi:</b> 11.00 WIB
        </p>

    </div>

</div>

<!-- Slide 5 -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Guest Pass
    </p>

    <h2 class="text-3xl font-semibold mt-4">
        QR Code 
    </h2>

    <img
        src="<?= $tampil ?>"
        class="w-52 mx-auto mt-6 rounded-2xl bg-white p-3 shadow-xl"
    >

    <p class="mt-5 text-white/80">
        Silahkan simpan qr ini untuk di tunjukkan saat registrasi kehadiran.
    </p>

</div>

<!-- Slide 6(LOKASI ACARA) -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Location
    </p>

    <h2 class="text-3xl font-semibold mt-4">
        Lokasi Acara
    </h2>

    <div class="w-20 h-[1px] bg-white/30 mx-auto my-6"></div>

    <p class="text-white/80 leading-relaxed">
        <?= $lokasiAcara ?>
    </p>

    <a href="<?= $linkMaps ?>" target="_blank"
       class="inline-block mt-6 bg-blue-500 hover:bg-blue-600 px-6 py-3 rounded-xl font-semibold transition">
        📍 Buka di Google Maps
    </a>

</div>

<!-- Slide Penutup -->
<div class="slide glass p-8 rounded-3xl text-center">

    <p class="text-sm uppercase tracking-[5px] text-white/60">
        Penutup
    </p>

    <h2 class="text-3xl font-semibold mt-4">
        Terima Kasih
    </h2>

    <div class="w-20 h-[1px] bg-white/30 mx-auto my-6"></div>

    <p class="text-white/80 leading-relaxed">
        Merupakan suatu kehormatan bagi kami apabila Bapak/Ibu/Saudara/i
        berkenan hadir dan memberikan doa restu pada hari bahagia kami.
        <br><br>
        Kami yang berbahagia,
    </p>

    <h3 class="text-2xl font-bold mt-6">
        <?= $namaPria ?> & <?= $namaWanita ?>
    </h3>

    <p class="mt-6 text-white/60 text-sm italic">
        “Tanpa mengurangi rasa hormat, mohon maaf apabila terdapat kesalahan kata dan penulisan.”
    </p>

</div>

<div id="navigation"
     class="flex justify-between mt-6 hidden">

    <button onclick="prevSlide()"
        class="bg-white/20 px-4 py-2 rounded-xl">
        ⬅ Prev
    </button>

    <button onclick="nextSlide()"
        class="bg-pink-500 px-4 py-2 rounded-xl">
        Next ➡
    </button>

</div>



</div>

<audio id="music" loop>
    <source src="assets/music/wedding.mp3" type="audio/mpeg">
</audio>

<script>

let slides = document.querySelectorAll('.slide');
let index = 0;


function showSlide(i){

    slides.forEach(s => s.classList.remove('active'));
    slides[i].classList.add('active');

    const nav = document.getElementById('navigation');

    if(i === 0){
        nav.classList.add('hidden');
    }else{
        nav.classList.remove('hidden');
    }

}



function nextSlide(){
    if(index < slides.length-1){
        index++;
        showSlide(index);
    }
}

function prevSlide(){
    if(index > 0){
        index--;
        showSlide(index);
    }
}

const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particlesArray = [];

class Particle {
    constructor(){
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 2 + 1;
        this.speedY = Math.random() * 0.5 + 0.2;
    }

    update(){
        this.y -= this.speedY;
        if(this.y < 0){
            this.y = canvas.height;
            this.x = Math.random() * canvas.width;
        }
    }

    draw(){
        ctx.fillStyle = "rgba(255,255,255,0.3)";
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fill();
    }
}

function init(){
    for(let i=0;i<80;i++){
        particlesArray.push(new Particle());
    }
}
init();

function animate(){
    ctx.clearRect(0,0,canvas.width,canvas.height);

    particlesArray.forEach(p=>{
        p.update();
        p.draw();
    });

    requestAnimationFrame(animate);
}
animate();


/* countdown */

let targetDate = new Date("<?= $tanggalAcara ?>").getTime();

setInterval(()=>{

    let now = new Date().getTime();
    let gap = targetDate - now;

    let hari = Math.floor(gap/(1000*60*60*24));
    let jam = Math.floor((gap%(1000*60*60*24))/(1000*60*60));
    let menit = Math.floor((gap%(1000*60*60))/(1000*60));
    let detik = Math.floor((gap%(1000*60))/1000);

    document.getElementById("countdown").innerHTML = `
        <div class="count-item">
            <div>${hari}</div>
            <small>Hari</small>
        </div>
        <div class="count-item">
            <div>${jam}</div>
            <small>Jam</small>
        </div>
        <div class="count-item">
            <div>${menit}</div>
            <small>Menit</small>
        </div>
        <div class="count-item">
            <div>${detik}</div>
            <small>Detik</small>
        </div>
    `;

},1000);


/* buka undangan */



document.getElementById('btnOpen')
.addEventListener('click', function(){

    document.getElementById('music').play();

    // confetti efek
    confetti({
        particleCount: 120,
        spread: 80,
        origin: { y: 0.6 }
    });

    index = 1;
    showSlide(index);

    document.getElementById('navigation')
        .classList.remove('hidden');

});





</script>

</body>
</html>
