<?php
// 1. Aktifkan Error Reporting (Penting agar tidak blank putih jika ada error)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Sertakan koneksi
include 'config.php';

// 3. Pastikan Session aktif
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// 4. Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    die("Error: Anda harus login terlebih dahulu.");
}

// 5. Cek apakah ID wishlist ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $wishlist_id = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];

    // 6. Jalankan Query Hapus
    // Kita tambahkan 'user_id' di WHERE agar user tidak bisa hapus wishlist orang lain lewat URL
    $query = "DELETE FROM wishlist WHERE id = '$wishlist_id' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $query)) {
        // Jika berhasil, lempar balik ke wishlist_view.php
        header("Location: wishlist_view.php?msg=Buku berhasil dihapus");
        exit();
    } else {
        // Jika query gagal, tampilkan pesan error database
        die("Gagal menghapus data: " . mysqli_error($conn));
    }
} else {
    // Jika ID tidak ada di URL
    die("Error: ID Wishlist tidak ditemukan di URL.");
}
?>