<?php 
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. Proteksi Halaman (Hanya admin)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Ambil ID dari URL dan Validasi
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$book = mysqli_fetch_assoc($result);

// Jika ID tidak ditemukan di database
if (!$book) {
    header("Location: admin.php");
    exit();
}

// 3. Logika Simpan Perubahan
if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $stock = (int)$_POST['stock'];

    $query = "UPDATE books SET title='$title', author='$author', stock=$stock WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: admin.php?msg=Buku berhasil diperbarui!");
        exit();
    } else {
        $error = "Gagal memperbarui data.";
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
    <title>Edit Koleksi - SmartLib</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #f8fafc, #eff6ff);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="max-w-xl w-full">
        <a href="admin.php" class="inline-flex items-center gap-2 text-slate-400 hover:text-indigo-600 font-bold text-xs uppercase tracking-[0.2em] mb-6 transition-all group">
            <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Kembali ke Panel Admin
        </a>

        <div class="glass-card p-10 rounded-[3rem] shadow-2xl shadow-indigo-100/50 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-5 mb-10">
                    <div class="bg-indigo-600 w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200 rotate-3">
                        <i class="fas fa-pen-nib text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Edit Buku</h2>
                        <p class="text-slate-400 text-sm font-medium italic">Modifikasi informasi koleksi perpus</p>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-xs font-black uppercase tracking-widest border border-red-100 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-lg"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Judul Koleksi</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" 
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl font-bold text-slate-700 outline-none transition-all" 
                               placeholder="Masukkan judul buku..." required>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Nama Penulis</label>
                        <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" 
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl font-bold text-slate-700 outline-none transition-all" 
                               placeholder="Siapa penulisnya?" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Stok Tersedia</label>
                        <div class="relative">
                            <input type="number" name="stock" value="<?= $book['stock'] ?>" 
                                   class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl font-bold text-slate-700 outline-none transition-all" 
                                   placeholder="0" required>
                            <i class="fas fa-boxes absolute right-6 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 pt-6">
                        <button type="submit" name="update" 
                                class="flex-grow bg-slate-900 hover:bg-indigo-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-indigo-100 transition-all uppercase text-[10px] tracking-[0.2em] active:scale-95 flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <p class="text-center mt-10 text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; 2026 SmartLib Management System
        </p>
    </div>
</body>
</html>