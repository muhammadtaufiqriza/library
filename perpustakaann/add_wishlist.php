<?php
// Aktifkan laporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah ada parameter book_id
if (isset($_GET['book_id'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = mysqli_real_escape_string($conn, $_GET['book_id']);

    // Cek duplikat agar tidak double di database
    $check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$user_id' AND book_id = '$book_id'");
    
    if (mysqli_num_rows($check) == 0) {
        $insert = mysqli_query($conn, "INSERT INTO wishlist (user_id, book_id) VALUES ('$user_id', '$book_id')");
        if($insert) {
            $msg = "Buku berhasil ditambah ke wishlist!";
        } else {
            $msg = "Gagal menambah wishlist: " . mysqli_error($conn);
        }
    } else {
        $msg = "Buku sudah ada di wishlist kamu.";
    }
} else {
    $msg = "ID Buku tidak ditemukan.";
}

header("Location: index.php?msg=" . urlencode($msg));
exit();
?>