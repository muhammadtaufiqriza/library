<?php 
include 'config.php'; 
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($check_user) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'siswa'; 
            $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
            } else {
                $error = "Gagal mendaftar!";
            }
        }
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
    <title>Join SmartLib</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-pattern { background-color: #f8fafc; background-image: radial-gradient(#6366f1 0.5px, transparent 0.5px); background-size: 24px 24px; }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-6">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-slate-100">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Daftar Akun</h2>
            <p class="text-slate-500 font-medium italic">Mulai petualangan literasimu</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="bg-orange-50 text-orange-600 p-4 rounded-2xl mb-6 text-center text-xs font-black uppercase tracking-widest border border-orange-100 italic">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase ml-2 mb-2 tracking-widest">Pilih Username</label>
                <input type="text" name="username" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white outline-none transition-all" placeholder="Username" required>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase ml-2 mb-2 tracking-widest">Password</label>
                <input type="password" name="password" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white outline-none transition-all" placeholder="Minimal 6 karakter" required>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase ml-2 mb-2 tracking-widest">Ulangi Password</label>
                <input type="password" name="confirm_password" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white outline-none transition-all" placeholder="Verifikasi password" required>
            </div>
            <button type="submit" name="register" class="w-full bg-indigo-600 hover:bg-slate-900 text-white font-black py-5 rounded-2xl shadow-xl shadow-indigo-100 transition-all uppercase text-xs tracking-widest">Daftar Sekarang</button>
        </form>
        
        <p class="mt-8 text-center text-sm font-bold text-slate-400 uppercase tracking-tighter">
            Sudah ada akun? <a href="login.php" class="text-indigo-600 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>