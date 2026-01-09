<?php include 'config.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$user_id = $_SESSION['user_id'];

// 1. Logika Pinjam
if (isset($_GET['pinjam'])) {
    $book_id = $_GET['pinjam'];
    $loan_date = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime('+7 days'));
    
    $check_stock = mysqli_query($conn, "SELECT stock FROM books WHERE id = '$book_id'");
    $s = mysqli_fetch_assoc($check_stock);
    
    if ($s['stock'] > 0) {
        mysqli_query($conn, "INSERT INTO loans (user_id, book_id, loan_date, return_date, status) VALUES ('$user_id', '$book_id', '$loan_date', '$return_date', 'dipinjam')");
        mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = '$book_id'");
        header("Location: index.php?msg=Buku berhasil dipinjam!");
        exit();
    } else {
        header("Location: index.php?msg=Maaf, stok habis!");
        exit();
    }
}

// 2. Logika Pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM books ORDER BY id DESC";
}
$books = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Katalog Buku - SmartLib</title>
    <style>
        .cover-fallback { display: none; }
        .img-error + .cover-fallback { display: flex; }
        .img-error { display: none; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-blue-600 text-white px-8 py-4 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <i class="fas fa-book-reader text-2xl"></i>
            <h1 class="text-2xl font-bold italic tracking-tighter">SmartLib</h1>
        </div>
        <div class="flex items-center gap-6">
            <a href="index.php" class="font-bold border-b-2 border-white pb-1">Katalog</a>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-full font-bold text-xs transition shadow-md">Logout</a>
        </div>
    </nav>

    <div class="p-8 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">Koleksi Buku Terkini</h2>
                <p class="text-gray-500">Halo <span class="text-blue-600 font-bold"><?= $_SESSION['username'] ?? 'Siswa' ?></span>, mau baca apa hari ini?</p>
            </div>
            
            <form action="" method="GET" class="relative w-full md:w-80">
                <input type="text" name="search" value="<?= $search ?>" placeholder="Cari judul atau penulis..." 
                       class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none shadow-sm">
                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
            </form>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700 rounded shadow-sm">
                <i class="fas fa-info-circle mr-2"></i> <?= htmlspecialchars($_GET['msg']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if(mysqli_num_rows($books) > 0): ?>
                <?php while($b = mysqli_fetch_assoc($books)): ?>
                <div class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-2xl transition-all border border-gray-100 group flex flex-col">
                    
                    <div class="relative h-72 w-full mb-4 overflow-hidden rounded-2xl bg-gray-100">
                        <?php if(!empty($b['image']) && $b['image'] != 'default.jpg'): ?>
                            <img src="uploads/<?= $b['image'] ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                 onerror="this.classList.add('img-error');">
                            
                            <div class="cover-fallback w-full h-full flex-col items-center justify-center bg-gradient-to-tr from-gray-100 to-gray-200">
                                <i class="fas fa-image text-4xl text-gray-300 mb-2"></i>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Gagal Memuat</span>
                            </div>
                        <?php else: ?>
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-blue-50 to-indigo-50 group-hover:from-blue-600 group-hover:to-blue-500 transition-all duration-300">
                                <i class="fas fa-book text-5xl text-blue-200 group-hover:text-white transition-colors"></i>
                                <span class="text-[10px] font-bold text-blue-300 group-hover:text-blue-100 mt-2 uppercase tracking-widest">No Cover</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="absolute top-3 left-3">
                            <span class="<?= $b['stock'] > 0 ? 'bg-green-500' : 'bg-red-500' ?> text-white text-[10px] font-black px-2 py-1 rounded-lg uppercase shadow-lg">
                                <?= $b['stock'] > 0 ? $b['stock'] . ' Tersedia' : 'Habis' ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex-grow px-2">
                        <h3 class="font-bold text-lg text-gray-800 mb-1 line-clamp-2 group-hover:text-blue-600 transition-colors uppercase tracking-tight"><?= $b['title'] ?></h3>
                        <p class="text-xs text-gray-400 mb-4 flex items-center italic">
                            <i class="fas fa-pen-nib mr-2 text-[10px]"></i> <?= $b['author'] ?>
                        </p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-50 px-2 pb-2">
                        <?php if($b['stock'] > 0): ?>
                            <a href="?pinjam=<?= $b['id'] ?>" 
                               onclick="return confirm('Pinjam buku \'<?= addslashes($b['title']) ?>\'?')" 
                               class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-blue-100 transition-all active:scale-95">
                                Pinjam Sekarang
                            </a>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-100 text-gray-400 py-3 rounded-xl text-sm font-bold cursor-not-allowed italic">
                                Stok Kosong
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <i class="fas fa-search text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-500 font-medium text-xl">Yah, buku yang kamu cari tidak ditemukan...</p>
                    <a href="index.php" class="text-blue-600 underline mt-2 inline-block font-bold">Refresh Katalog</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center py-10 text-gray-400 text-sm">
        &copy; 2026 SmartLib Perpustakaan Digital &bull; Sistem Sempurna
    </footer>
</body>
</html>