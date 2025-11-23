<?php
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_username = $_POST['email_username']; // Bisa email atau username (untuk admin)
    $password = $_POST['password'];

    if ($email_username === 'xadmin' || $email_username === 'vadmin') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'user'");
    }
    
    $stmt->execute([$email_username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {        // jika password benar data kesimpan di session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        // mengarahkan berdasarkan role
        if ($user['role'] == 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
    // Password atau email salah
    // Redirect kembali ke login.php dengan parameter ?error=salah
    header("Location: login.php?error=salah");
    exit();
    }
}
?>