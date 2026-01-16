<?php
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data wishlist JOIN dengan books
$query = "SELECT books.*, wishlist.id as wishlist_id 
          FROM wishlist 
          JOIN books ON wishlist.book_id = books.id 
          WHERE wishlist.user_id = '$user_id' 
          ORDER BY wishlist.id DESC";

$wishlist_items = mysqli_query($conn, $query);
$total_wishlist = mysqli_num_rows($wishlist_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Favorit Saya - SmartLib</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-pink { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(244, 114, 182, 0.2); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="gradient-pink p-2.5 rounded-xl shadow-lg shadow-pink-200">
                    <i class="fas fa-heart text-white"></i>
                </div>
                <h1 class="text-xl font-black text-gray-800 tracking-tight">Koleksi <span class="text-pink-500">Favorit</span></h1>
            </div>
            <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2 rounded-xl text-sm font-bold transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
            <div>
                <h2 class="text-3xl font-black text-gray-800">Halo, <?= $_SESSION['username'] ?>! 👋</h2>
                <p class="text-gray-500 font-medium">Ini adalah daftar buku yang kamu simpan untuk dibaca nanti.</p>
            </div>
            <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-500">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Favorit</p>
                    <p class="text-xl font-black text-gray-800"><?= $total_wishlist ?> Buku</p>
                </div>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="mb-8 p-4 bg-pink-50 border-l-4 border-pink-500 text-pink-700 rounded-r-xl font-medium animate-pulse">
                <i class="fas fa-info-circle mr-2"></i> <?= htmlspecialchars($_GET['msg']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if ($total_wishlist > 0): ?>
                <?php while($row = mysqli_fetch_assoc($wishlist_items)): ?>
                    <div class="bg-white rounded-[2.5rem] p-4 shadow-sm border border-gray-100 card-hover transition-all duration-300 group">
                        
                        <div class="relative h-48 w-full bg-slate-50 rounded-[2rem] flex flex-col items-center justify-center mb-4 transition-colors group-hover:bg-pink-50">
                            <i class="fas fa-book-bookmark text-5xl text-slate-200 group-hover:text-pink-200 transition-colors"></i>
                            
                            <div class="absolute top-3 right-3">
                                <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black text-gray-800 shadow-sm border border-gray-100">
                                    Stok: <?= $row['stock'] ?>
                                </span>
                            </div>
                        </div>

                        <div class="px-2">
                            <h3 class="font-black text-gray-800 text-lg leading-tight mb-1 line-clamp-1"><?= $row['title'] ?></h3>
                            <p class="text-xs text-gray-400 font-medium italic mb-4">Oleh: <?= $row['author'] ?></p>
                            
                            <div class="flex gap-2">
                                <a href="index.php?pinjam=<?= $row['id'] ?>" class="flex-[3] bg-emerald-500 hover:bg-emerald-600 text-white text-center py-3 rounded-2xl text-xs font-black shadow-lg shadow-emerald-100 transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-shopping-basket"></i> Pinjam
                                </a>
                                <a href="hapus_wishlist.php?id=<?= $row['wishlist_id'] ?>" 
                                   onclick="return confirm('Hapus dari favorit?')"
                                   class="flex-1 bg-red-50 hover:bg-red-500 text-red-500 hover:text-white py-3 rounded-2xl text-xs font-black transition-all flex items-center justify-center shadow-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center text-gray-200 mb-6">
                        <i class="fas fa-heart-broken text-5xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-800">Wishlist Masih Kosong</h3>
                    <p class="text-gray-400 max-w-xs mx-auto mt-2 mb-8 font-medium">Sepertinya kamu belum menemukan buku yang bikin jatuh cinta.</p>
                    <a href="index.php" class="bg-gray-800 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all shadow-xl">
                        Jelajahi Katalog
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>