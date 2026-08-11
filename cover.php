
<?php
include 'koneksi.php';

$kode = $_GET['kode'] ?? '';

$query = mysqli_query(
    $conn,
    "SELECT * FROM tamu
    WHERE qr_code='$kode'
    OR MD5(nama)='$kode'
    LIMIT 1"
);

$data = mysqli_fetch_assoc($query);

$nama = $data['nama'] ?? 'Tamu Undangan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>The Wedding Of</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html,
body{
    width:100%;
    height:100%;
    font-family:'Poppins',sans-serif;
}

body{
    background:url('assets/img/bg-marble.jpg') center center/cover no-repeat;
    overflow:hidden;
}

.overlay{
    position:fixed;
    inset:0;
    background:
    linear-gradient(
        to bottom,
        rgba(255,255,255,.05),
        rgba(0,0,0,.85)
    );
}

.cover{
    position:relative;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:#fff;
    padding:20px;
}

.content{
    position:relative;
    z-index:2;
    max-width:500px;
    width:100%;
}

.top-title{
    font-family:'Great Vibes',cursive;
    font-size:32px;
    margin-bottom:10px;
}

.initial{
    font-family:'Great Vibes',cursive;
    font-size:90px;
    color:#111;
    text-shadow:
        0 2px 10px rgba(255,255,255,.3);
}

.arch-photo{
    width:260px;
    height:360px;
    margin:0 auto 25px;
    overflow:hidden;
    border-radius:150px 150px 40px 40px;
    border:5px solid rgba(255,255,255,.9);
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.arch-photo img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.kepada{
    font-size:20px;
    margin-bottom:10px;
}

.nama-tamu{
    font-family:'Great Vibes',cursive;
    font-size:55px;
    margin-bottom:15px;
}

.note{
    font-size:13px;
    opacity:.85;
    margin-bottom:25px;
}

.btn-open{
    background:#496a7a;
    color:#fff;
    border:none;
    padding:15px 35px;
    border-radius:15px;
    font-size:18px;
    cursor:pointer;
    transition:.3s;
}

.btn-open:hover{
    background:#5a7d8e;
    transform:translateY(-2px);
}

@media(max-width:768px){

    .initial{
        font-size:70px;
    }

    .arch-photo{
        width:220px;
        height:310px;
    }

    .nama-tamu{
        font-size:42px;
    }

}
</style>
</head>
<body>

<div class="overlay"></div>

<section class="cover">

    <div class="content">

        <div class="top-title">
            The Wedding Of
        </div>

        <div class="initial">
            R & B
        </div>

        <div class="arch-photo">
            <img src="assets/img/pasangan.jpg" alt="">
        </div>

        <div class="kepada">
            Kepada Yth.
        </div>

        <div class="nama-tamu">
            <?= htmlspecialchars($nama) ?>
        </div>

        <div class="note">
            Mohon maaf apabila ada kesalahan penulisan nama/gelar
        </div>

        <button id="btnOpen" class="btn-open">
            ✉ Buka Undangan
        </button>

    </div>

</section>

<audio id="music" loop>
    <source src="assets/music/wedding.mp3" type="audio/mpeg">
</audio>

<script>

document.getElementById('btnOpen')
.addEventListener('click', function(){

    document.getElementById('music').play();

    setTimeout(function(){

        window.location.href =
        'invite.php?kode=<?= urlencode($kode) ?>';

    }, 500);

});

</script>

</body>
</html>

