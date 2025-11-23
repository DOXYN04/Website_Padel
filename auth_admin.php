<?php
if (session_status() === PHP_SESSION_NONE) {     // session dimulai
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {  //kondisi yang berguna unutk Cek apakah login rolenya sebagai admin
    header("Location: ../login.php");     // Jika bukan admin, kembali  ke halaman login
    exit();
}
require_once '../config/db.php';  // Jika admin, kita bisa sertakan koneksi DB untuk halaman admin
?>