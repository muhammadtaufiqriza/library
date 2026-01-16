<?php
// Memulai session agar sistem tahu session mana yang akan dihapus
session_start();

// Menghapus semua variabel session yang tersimpan
$_SESSION = array();

// Menghapus session secara total dari memori server
session_destroy();

// Mengarahkan pengguna kembali ke halaman login dengan pesan sukses (opsional)
header("Location: login.php");
exit();
?>