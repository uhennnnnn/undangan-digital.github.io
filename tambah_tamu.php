<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Tamu</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:linear-gradient(135deg,#0b0f2f,#1b1857);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.box{
    width:100%;
    max-width:1100px;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:20px;
    padding:30px;
    backdrop-filter:blur(10px);
}

h2{
    color:white;
    margin-bottom:25px;
    font-size:38px;
}

/* KOLOM KE SAMPING */
.form-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
    margin-bottom:20px;
}

.input-box input{
    width:100%;
    padding:16px;
    border:none;
    outline:none;
    border-radius:12px;
    background:rgba(255,255,255,0.12);
    color:white;
    font-size:16px;
}

.input-box input::placeholder{
    color:#cfcfe7;
}

button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:12px;
    background:#5d63f0;
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#7378ff;
}

/* HP */
@media(max-width:900px){
    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>
</head>
<body>

<script>
function konfirmasiTamu() {

    let nama = document.querySelector('input[name="nama"]').value;
    let alamat = document.querySelector('input[name="alamat"]').value;
    let nohp = document.querySelector('input[name="no_hp"]').value;

    return confirm(
        "KONFIRMASI TAMU\n\n" +
        "Nama : " + nama + "\n" +
        "Alamat : " + alamat + "\n" +
        "No HP : " + nohp + "\n\n" +
        "Data tamu akan ditambahkan.\n\n" +
        "Klik OK untuk melanjutkan atau Batal untuk membatalkan."
    );
}
</script>

<div class="box">
    <h2>Tambah Tamu</h2>

    <form action="simpan_tamu.php" method="POST" onsubmit="return konfirmasiTamu()">

        <div class="form-grid">
            <div class="input-box">
                <input type="text" name="nama" placeholder="Nama Tamu" required>
            </div>

            <div class="input-box">
                <input type="text" name="alamat" placeholder="Alamat" required>
            </div>

            <div class="input-box">
                <input type="text" name="no_hp" placeholder="No HP" required>
            </div>
        </div>

        <button type="submit">Simpan</button>

    </form>
</div>

</body>
</html>