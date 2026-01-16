<?php include 'config.php';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . ($user['role'] == 'admin' ? 'admin.php' : 'index.php'));
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Login - SmartLib</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-6">
    <div class="bg-white/90 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-white/20">
        <div class="text-center mb-10">
            <div class="bg-indigo-600 w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-4 rotate-3 shadow-xl shadow-indigo-200">
                <i class="fas fa-book-reader text-white text-3xl"></i>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Selamat Datang</h2>
            <p class="text-slate-500 font-medium">Masuk ke SmartLib Ecosystem</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-center text-xs font-black uppercase tracking-widest border border-red-100">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase ml-2 mb-2 tracking-widest">Username</label>
                <input type="text" name="username" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white outline-none transition-all" placeholder="ID Pengguna" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase ml-2 mb-2 tracking-widest">Password</label>
                <input type="password" name="password" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white outline-none transition-all" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-indigo-100 transition-all uppercase text-xs tracking-[0.2em] active:scale-95">Masuk Sekarang</button>
        </form>

        <p class="text-center mt-8 text-slate-500 text-sm font-medium">
            Belum bergabung? <a href="register.php" class="text-indigo-600 font-black hover:underline">Buat Akun</a>
        </p>
    </div>
</body>
</html>