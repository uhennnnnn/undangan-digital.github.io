<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "123"){
        $_SESSION['login'] = true;

        echo "
        <!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Mengalihkan...</title>
            <script src='https://cdn.tailwindcss.com'></script>
        </head>
        <body class='bg-slate-950 flex items-center justify-center min-h-screen'>

            <div class='text-center'>
                <div class='w-20 h-20 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mx-auto'></div>

                <h2 class='text-white text-2xl font-bold mt-6'>
                    Login Berhasil
                </h2>

                <p class='text-white/70 mt-2'>
                    Tunggu, Anda sedang diarahkan ke halaman dashboard...
                </p>
            </div>

            <script>
                setTimeout(function(){
                    window.location.href='dashboard.php';
                }, 2500);
            </script>

        </body>
        </html>
        ";
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin</title>

<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 px-4">

<!-- BACKGROUND BLUR -->
<div class="absolute inset-0 overflow-hidden">
    <div class="w-72 h-72 bg-indigo-500/20 blur-3xl rounded-full absolute top-10 left-10"></div>
    <div class="w-72 h-72 bg-cyan-500/20 blur-3xl rounded-full absolute bottom-10 right-10"></div>
</div>

<!-- LOGIN BOX -->
<div class="relative z-10 w-full max-w-md bg-white/10 backdrop-blur-2xl border border-white/20 shadow-2xl rounded-3xl p-8">

    <div class="text-center mb-8">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-indigo-500 flex items-center justify-center text-3xl shadow-xl">
            🔐
        </div>

        <h1 class="text-3xl font-bold text-white mt-4">Login Admin</h1>
        <p class="text-white/60 mt-2"></p>
    </div>

    <?php if(isset($error)): ?>
    <div class="mb-4 p-3 rounded-2xl bg-red-500/20 border border-red-400/30 text-red-200 text-sm">
        <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <div>
            <label class="text-white/70 text-sm">Username</label>
            <input type="text" name="username" required
            placeholder="Masukkan username"
            class="w-full mt-2 p-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/40 outline-none focus:border-indigo-400">
        </div>

        <div>
            <label class="text-white/70 text-sm">Password</label>
            <input type="password" name="password" required
            placeholder="Masukkan password"
            class="w-full mt-2 p-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/40 outline-none focus:border-indigo-400">
        </div>

        <button type="submit" name="login"
        class="w-full py-4 bg-indigo-500 hover:bg-indigo-600 rounded-2xl text-white font-bold text-lg transition">
            Login
        </button>

    </form>

    <div class="mt-6 text-center text-white/50 text-sm">
        © 2026 Admin Panel
    </div>

</div>

</body>
</html>