<?php 
include 'config.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Logika Tambah Buku (Create) + UPLOAD GAMBAR
if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $stock = (int)$_POST['stock'];
    
    // Logika Gambar
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    
    if ($image_name) {
        // Buat nama unik agar file tidak tertimpa (Contoh: 172345_buku.jpg)
        $new_image_name = time() . "_" . $image_name;
        move_uploaded_file($tmp_name, 'uploads/' . $new_image_name);
    } else {
        $new_image_name = 'default.jpg';
    }

    mysqli_query($conn, "INSERT INTO books (title, author, stock, image) VALUES ('$title', '$author', '$stock', '$new_image_name')");
    header("Location: admin.php?msg=Buku Berhasil Ditambahkan");
    exit();
}

// 3. Logika Hapus Buku (Delete)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Opsional: Hapus file fisik di folder uploads agar tidak menumpuk
    $res = mysqli_query($conn, "SELECT image FROM books WHERE id=$id");
    $data = mysqli_fetch_assoc($res);
    if($data['image'] != 'default.jpg') {
        unlink("uploads/" . $data['image']);
    }

    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
    header("Location: admin.php?msg=Buku Berhasil Dihapus");
    exit();
}

// 4. Logika Pengembalian Buku
if (isset($_GET['kembalikan'])) {
    $loan_id = (int)$_GET['kembalikan'];
    $loan_data = mysqli_query($conn, "SELECT book_id FROM loans WHERE id=$loan_id");
    $loan = mysqli_fetch_assoc($loan_data);
    $book_id = $loan['book_id'];

    mysqli_query($conn, "UPDATE loans SET status='kembali' WHERE id=$loan_id");
    mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id=$book_id");
    header("Location: admin.php?msg=Buku Telah Dikembalikan");
    exit();
}

// 5. Ambil Data
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
$loans = mysqli_query($conn, "SELECT loans.*, users.username, books.title 
                              FROM loans 
                              JOIN users ON loans.user_id = users.id 
                              JOIN books ON loans.book_id = books.id 
                              WHERE status='dipinjam' ORDER BY loan_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Admin Dashboard - SmartLib</title>
</head>
<body class="bg-slate-50 font-sans">

    <nav class="bg-white shadow-sm px-8 py-4 flex justify-between items-center sticky top-0 z-50 border-b">
        <div class="flex items-center gap-2">
            <div class="bg-blue-600 p-2 rounded-lg text-white shadow-lg shadow-blue-200">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Admin Panel</h1>
        </div>
        <div class="flex items-center gap-6">
            <span class="text-sm text-gray-500">Halo, <b class="text-blue-600"><?= $_SESSION['username'] ?? 'Administrator' ?></b></span>
            <a href="logout.php" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-red-600 hover:text-white transition-all shadow-sm">Logout</a>
        </div>
    </nav>

    <main class="p-6 max-w-7xl mx-auto space-y-8">
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm flex items-center justify-between">
                <span><i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($_GET['msg']) ?></span>
                <a href="admin.php" class="text-green-800 font-bold text-xs uppercase">Tutup</a>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-plus-circle mr-2 text-blue-600"></i>Tambah Buku Baru
                    </h2>
                    <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Judul Buku</label>
                            <input type="text" name="title" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Judul Buku..." required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Penulis</label>
                            <input type="text" name="author" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Nama Penulis..." required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Stok</label>
                                <input type="number" name="stock" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="0" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Cover (IMG)</label>
                                <input type="file" name="image" class="w-full p-2.5 bg-gray-50 border border-gray-100 rounded-2xl text-[10px]" accept="image/*">
                            </div>
                        </div>
                        <button type="submit" name="add_book" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-95">
                            Simpan Koleksi
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 bg-orange-50/30 flex justify-between items-center">
                        <h2 class="font-bold text-orange-700 flex items-center uppercase text-sm tracking-wider">
                            <i class="fas fa-hourglass-half mr-2 text-orange-500"></i> Pinjaman Berlangsung
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase tracking-widest font-black">
                                <tr>
                                    <th class="p-5">Peminjam</th>
                                    <th class="p-5">Judul Buku</th>
                                    <th class="p-5 text-center">Batas</th>
                                    <th class="p-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm">
                                <?php while($l = mysqli_fetch_assoc($loans)): ?>
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-5 font-bold text-gray-700"><?= $l['username'] ?></td>
                                    <td class="p-5 text-gray-600"><?= $l['title'] ?></td>
                                    <td class="p-5 text-center"><span class="text-red-500 font-bold px-3 py-1 bg-red-50 rounded-full text-xs"><?= $l['return_date'] ?></span></td>
                                    <td class="p-5 text-center">
                                        <a href="?kembalikan=<?= $l['id'] ?>" class="bg-green-500 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-green-600 shadow-lg shadow-green-100 inline-block transition">Selesai</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 bg-blue-50/30">
                        <h2 class="font-bold text-blue-700 flex items-center uppercase text-sm tracking-wider">
                            <i class="fas fa-layer-group mr-2 text-blue-500"></i> Katalog Data Buku
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase tracking-widest font-black">
                                <tr>
                                    <th class="p-5">Cover</th>
                                    <th class="p-5">Info Buku</th>
                                    <th class="p-5 text-center">Stok</th>
                                    <th class="p-5 text-center">Opsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm">
                                <?php while($row = mysqli_fetch_assoc($books)): ?>
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-5">
                                        <img src="uploads/<?= $row['image'] ?>" class="w-12 h-16 object-cover rounded-lg shadow-sm border border-gray-200" onerror="this.src='https://via.placeholder.com/150x200?text=No+Cover'">
                                    </td>
                                    <td class="p-5">
                                        <div class="font-bold text-gray-800"><?= $row['title'] ?></div>
                                        <div class="text-xs text-gray-400 italic"><?= $row['author'] ?></div>
                                    </td>
                                    <td class="p-5 text-center">
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-black"><?= $row['stock'] ?></span>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="edit_buku.php?id=<?= $row['id'] ?>" class="w-8 h-8 flex items-center justify-center bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus buku ini?')" class="w-8 h-8 flex items-center justify-center bg-red-50 text-red-400 rounded-lg hover:bg-red-500 hover:text-white transition">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </a>
                                        </div>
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