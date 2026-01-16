<?php 
include 'config.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Logika Tambah Buku
if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $stock = (int)$_POST['stock'];
    
    mysqli_query($conn, "INSERT INTO books (title, author, stock) VALUES ('$title', '$author', '$stock')");
    header("Location: admin.php?msg=Buku Berhasil Ditambahkan");
    exit();
}

// 3. Logika Hapus Buku (Sudah Diperbaiki)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Hapus dulu semua riwayat pinjam yang berhubungan dengan buku ini
    mysqli_query($conn, "DELETE FROM loans WHERE book_id=$id");
    
    // Baru hapus bukunya
    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
    
    header("Location: admin.php?msg=Buku dan riwayatnya berhasil dihapus");
    exit();
}

// 4. Logika Pengembalian Buku oleh Admin
if (isset($_GET['kembalikan'])) {
    $loan_id = (int)$_GET['kembalikan'];
    $loan_data = mysqli_query($conn, "SELECT book_id FROM loans WHERE id=$loan_id");
    $loan = mysqli_fetch_assoc($loan_data);
    $book_id = $loan['book_id'];

    mysqli_query($conn, "UPDATE loans SET status='kembali', notif_admin=NULL WHERE id=$loan_id");
    mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id=$book_id");
    header("Location: admin.php?msg=Buku Telah Dikembalikan");
    exit();
}

// 5. Logika Hapus Notifikasi (Klik Silang)
if (isset($_GET['clear_notif'])) {
    $nid = (int)$_GET['clear_notif'];
    mysqli_query($conn, "UPDATE loans SET notif_admin = NULL WHERE id = $nid");
    header("Location: admin.php");
    exit();
}

// 6. Ambil Data (Query diperbaiki tanpa users.phone)
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
$loans = mysqli_query($conn, "SELECT loans.*, users.username, books.title 
                              FROM loans 
                              JOIN users ON loans.user_id = users.id 
                              JOIN books ON loans.book_id = books.id 
                              WHERE status='dipinjam' ORDER BY return_date ASC");

// Ambil notif pengembalian terbaru
$notif_query = mysqli_query($conn, "SELECT id, notif_admin FROM loans WHERE notif_admin IS NOT NULL ORDER BY id DESC LIMIT 1");
$notif_data = mysqli_fetch_assoc($notif_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Admin Dashboard - SmartLib</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="gradient-bg text-white px-6 py-4 shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 backdrop-blur-lg p-3 rounded-2xl shadow-lg">
                    <i class="fas fa-crown text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight">Admin Dashboard</h1>
                    <p class="text-xs text-white/70 font-medium">Control Panel Perpustakaan</p>
                </div>
            </div>
            <a href="logout.php" class="bg-white/20 backdrop-blur-lg hover:bg-white/30 px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2">
                <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
            </a>
        </div>
    </nav>

    <?php if ($notif_data): ?>
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <div class="bg-indigo-600 text-white p-5 rounded-2xl shadow-xl flex justify-between items-center animate-pulse border-2 border-white/20">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 p-3 rounded-xl"><i class="fas fa-bell"></i></div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-200">Info Pengembalian Baru</p>
                    <p class="font-bold"><?= $notif_data['notif_admin'] ?></p>
                </div>
            </div>
            <a href="?clear_notif=<?= $notif_data['id'] ?>" class="hover:bg-white/10 p-2 rounded-lg transition-all"><i class="fas fa-times"></i></a>
        </div>
    </div>
    <?php endif; ?>

    <main class="p-6 max-w-7xl mx-auto space-y-6">
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-2xl shadow-sm flex items-center justify-between card-hover">
                <div class="flex items-center gap-3">
                    <div class="bg-emerald-500 text-white w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-check"></i></div>
                    <span class="font-semibold"><?= htmlspecialchars($_GET['msg']) ?></span>
                </div>
                <a href="admin.php" class="text-emerald-600 hover:text-emerald-800 font-bold text-sm"><i class="fas fa-times"></i></a>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 sticky top-24 card-hover">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <div class="bg-gradient-to-br from-violet-500 to-purple-600 text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg"><i class="fas fa-plus"></i></div>
                        <h2 class="text-lg font-bold text-gray-800">Tambah Buku</h2>
                    </div>
                    <form method="POST" action="" class="space-y-4">
                        <input type="text" name="title" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500" placeholder="Judul Buku" required>
                        <input type="text" name="author" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500" placeholder="Penulis" required>
                        <input type="number" name="stock" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500" placeholder="Stok" required>
                        <button type="submit" name="add_book" class="w-full gradient-bg text-white font-bold py-4 rounded-xl shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan Buku
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden card-hover">
                    <div class="p-5 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-orange-100 font-bold">Pinjaman Berlangsung</div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 uppercase text-xs text-gray-500">
                                <tr><th class="p-4 text-left">User</th><th class="p-4 text-left">Buku</th><th class="p-4 text-center">Deadline</th><th class="p-4 text-center">Aksi</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                <?php while($l = mysqli_fetch_assoc($loans)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-semibold"><?= $l['username'] ?></td>
                                    <td class="p-4"><?= $l['title'] ?></td>
                                    <td class="p-4 text-center"><span class="text-red-500 font-bold bg-red-50 px-3 py-1 rounded-full"><?= date('d M Y', strtotime($l['return_date'])) ?></span></td>
                                    <td class="p-4 text-center"><a href="?kembalikan=<?= $l['id'] ?>" class="bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-md">Selesai</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden card-hover">
                    <div class="p-5 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-violet-100 font-bold">Katalog Buku</div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 uppercase text-xs text-gray-500">
                                <tr><th class="p-4 text-left">Informasi Buku</th><th class="p-4 text-center">Stok</th><th class="p-4 text-center">Aksi</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                <?php while($row = mysqli_fetch_assoc($books)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4"><b><?= $row['title'] ?></b><br><small class="text-gray-400 italic"><?= $row['author'] ?></small></td>
                                    <td class="p-4 text-center font-bold text-violet-600"><?= $row['stock'] ?></td>
                                    <td class="p-4 text-center flex justify-center gap-2">
                                        <a href="edit_buku.php?id=<?= $row['id'] ?>" class="text-orange-500 hover:bg-orange-50 p-2 rounded-lg"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-500 hover:bg-red-50 p-2 rounded-lg"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>