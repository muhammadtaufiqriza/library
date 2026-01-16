<?php 
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) header("Location: login.php");
$user_id = $_SESSION['user_id'];

// 1. LOGIKA WISHLIST (TAMBAH/HAPUS)
if (isset($_GET['add_wishlist'])) {
    $b_id = (int)$_GET['add_wishlist'];
    $cek = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id=$user_id AND book_id=$b_id");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "INSERT INTO wishlist (user_id, book_id) VALUES ($user_id, $b_id)");
    }
    header("Location: index.php?msg=Berhasil ditambah ke wishlist!");
    exit();
}

if (isset($_GET['remove_wishlist'])) {
    $w_id = (int)$_GET['remove_wishlist'];
    mysqli_query($conn, "DELETE FROM wishlist WHERE id=$w_id AND user_id=$user_id");
    header("Location: index.php?msg=Dihapus dari wishlist!");
    exit();
}

// 2. LOGIKA PINJAM
if (isset($_POST['pinjam_buku'])) {
    $book_id = $_POST['book_id'];
    $duration = (int)$_POST['duration'];
    $loan_date = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime("+$duration days"));

    $q_stock = mysqli_query($conn, "SELECT stock FROM books WHERE id = '$book_id'");
    $s_data = mysqli_fetch_assoc($q_stock);

    if ($s_data['stock'] > 0) {
        mysqli_query($conn, "INSERT INTO loans (user_id, book_id, loan_date, return_date, status) VALUES ('$user_id', '$book_id', '$loan_date', '$return_date', 'dipinjam')");
        mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = '$book_id'");
        header("Location: index.php?msg=Buku berhasil dipinjam!");
    } else {
        header("Location: index.php?msg=Stok habis!");
    }
    exit();
}

// 3. LOGIKA KEMBALI
if (isset($_GET['return_now'])) {
    $loan_id = (int)$_GET['return_now'];
    $u_name = $_SESSION['username'];
    $info = mysqli_query($conn, "SELECT b.title, l.book_id FROM loans l JOIN books b ON l.book_id = b.id WHERE l.id = $loan_id");
    $d = mysqli_fetch_assoc($info);
    $title = $d['title'];
    $b_id = $d['book_id'];
    $msg_notif = "User **$u_name** mengembalikan buku **$title**!";
    
    mysqli_query($conn, "UPDATE loans SET status='kembali', notif_admin='$msg_notif' WHERE id=$loan_id");
    mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id=$b_id");
    header("Location: index.php?msg=Buku dikembalikan!");
    exit();
}

// 4. DATA UNTUK VIEW
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$query = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%' ORDER BY id DESC";
$books = mysqli_query($conn, $query);

$my_loans = mysqli_query($conn, "SELECT l.id, b.title, l.return_date FROM loans l JOIN books b ON l.book_id = b.id WHERE l.user_id = '$user_id' AND l.status='dipinjam'");

$my_wishlist = mysqli_query($conn, "SELECT w.id as w_id, b.title, b.author, b.id as b_id FROM wishlist w JOIN books b ON w.book_id = b.id WHERE w.user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>SmartLib - Digital Library</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background: #fdfdff; }
        .gradient-main { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); }
        .card-custom { transition: all 0.4s ease; border: 1px solid #f1f5f9; position: relative; }
        .card-custom:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.15); }
    </style>
</head>
<body>
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="gradient-main p-3 rounded-2xl text-white shadow-lg"><i class="fas fa-book-reader"></i></div>
                <h1 class="text-2xl font-black text-slate-800">SmartLib</h1>
            </div>
            <div class="flex items-center gap-6">
                <a href="#wishlist" class="text-slate-500 hover:text-pink-500 transition-colors relative">
                    <i class="fas fa-heart text-xl"></i>
                    <?php if(mysqli_num_rows($my_wishlist) > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full"><?= mysqli_num_rows($my_wishlist) ?></span>
                    <?php endif; ?>
                </a>
                <a href="logout.php" class="text-red-500 font-extrabold text-xs uppercase tracking-tighter">Keluar</a>
            </div>
        </div>
    </nav>

    <header class="gradient-main py-20 px-6 mb-10">
        <div class="max-w-7xl mx-auto text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="text-white space-y-4">
                <h2 class="text-5xl font-black leading-tight">Halo, <?= $_SESSION['username'] ?>!</h2>
                <p class="text-white/80 font-medium text-lg italic">"Buku adalah jendela dunia, mari buka satu hari ini."</p>
            </div>
            <form action="" method="GET" class="w-full md:w-[450px] relative group">
                <input type="text" name="search" value="<?= $search ?>" placeholder="Cari judul buku..." class="w-full bg-white/20 border-2 border-white/30 rounded-[2rem] px-8 py-5 text-white placeholder-white/60 outline-none focus:bg-white focus:text-slate-800 transition-all shadow-2xl">
                <button class="absolute right-4 top-1/2 -translate-y-1/2 bg-white text-indigo-600 p-3 rounded-full shadow-lg"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6">
        
        <section class="mb-16">
            <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-3"><i class="fas fa-clock text-indigo-500"></i> Pinjaman Aktif</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if(mysqli_num_rows($my_loans) > 0): ?>
                    <?php while($ml = mysqli_fetch_assoc($my_loans)): ?>
                        <div class="bg-white border-2 border-indigo-50 p-6 rounded-[2rem] flex items-center justify-between group shadow-sm hover:shadow-md transition-all">
                            <div>
                                <h4 class="font-black text-slate-800 truncate w-40"><?= $ml['title'] ?></h4>
                                <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest">Tempo: <?= date('d M Y', strtotime($ml['return_date'])) ?></p>
                            </div>
                            <a href="?return_now=<?= $ml['id'] ?>" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black shadow-lg hover:bg-slate-900 transition-all">KEMBALIKAN</a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full p-10 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] text-center text-slate-400 font-medium">Belum ada buku yang dipinjam.</div>
                <?php endif; ?>
            </div>
        </section>

        <section id="wishlist" class="mb-16">
            <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-3"><i class="fas fa-heart text-pink-500"></i> Wishlist Saya</h3>
            <div class="flex gap-4 overflow-x-auto pb-6 scrollbar-hide">
                <?php if(mysqli_num_rows($my_wishlist) > 0): ?>
                    <?php while($mw = mysqli_fetch_assoc($my_wishlist)): ?>
                        <div class="min-w-[280px] bg-white p-6 rounded-[2.5rem] border border-pink-50 shadow-sm flex flex-col justify-between">
                            <div>
                                <h4 class="font-black text-slate-800 line-clamp-1"><?= $mw['title'] ?></h4>
                                <p class="text-xs text-slate-400 mb-4"><?= $mw['author'] ?></p>
                            </div>
                            <div class="flex gap-2">
                                <a href="?remove_wishlist=<?= $mw['w_id'] ?>" class="flex-grow bg-pink-50 text-pink-500 text-center py-2 rounded-xl text-[10px] font-bold hover:bg-pink-500 hover:text-white transition-all">Hapus</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-slate-400 italic text-sm">Wishlist kosong.</p>
                <?php endif; ?>
            </div>
        </section>

        <h3 class="text-3xl font-black text-slate-800 mb-10 text-center">Jelajahi Koleksi</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php while($b = mysqli_fetch_assoc($books)): ?>
                <div class="bg-white rounded-[2.5rem] card-custom overflow-hidden flex flex-col">
                    <div class="h-56 bg-slate-50 flex items-center justify-center relative group">
                        <i class="fas fa-book-open text-5xl text-slate-200"></i>
                        <a href="?add_wishlist=<?= $b['id'] ?>" class="absolute top-4 right-4 bg-white/80 backdrop-blur text-pink-500 w-10 h-10 rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-transform">
                            <i class="fas fa-heart"></i>
                        </a>
                        <span class="absolute bottom-4 left-6 bg-indigo-600 text-white text-[9px] font-black px-3 py-1 rounded-full shadow-lg"><?= $b['stock'] ?> READY</span>
                    </div>
                    <div class="p-8 flex-grow">
                        <h4 class="text-lg font-black text-slate-800 mb-1 line-clamp-2"><?= $b['title'] ?></h4>
                        <p class="text-xs font-bold text-slate-400 italic mb-6"><?= $b['author'] ?></p>
                        
                        <?php if($b['stock'] > 0): ?>
                            <form method="POST" class="space-y-4">
                                <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
                                <div class="flex items-center gap-3 bg-slate-50 p-2 rounded-xl">
                                    <label class="text-[9px] font-black text-slate-400 uppercase ml-2">Durasi</label>
                                    <select name="duration" class="bg-transparent border-none text-xs font-bold text-indigo-600 outline-none flex-grow">
                                        <option value="3">3 Hari</option><option value="7" selected>7 Hari</option>
                                    </select>
                                </div>
                                <button type="submit" name="pinjam_buku" class="w-full bg-slate-900 text-white font-black py-4 rounded-2xl hover:bg-indigo-600 transition-all shadow-xl shadow-indigo-100 uppercase text-[10px] tracking-widest">Pinjam</button>
                            </form>
                        <?php else: ?>
                            <button disabled class="w-full bg-slate-100 text-slate-400 font-black py-4 rounded-2xl text-[10px] uppercase">Habis</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <footer class="bg-white py-20 mt-20 border-t border-gray-100 text-center">
        <p class="text-slate-400 font-bold text-[10px] tracking-[0.3em] uppercase">&copy; 2026 SmartLib Ecosystem</p>
    </footer>
</body>
</html>