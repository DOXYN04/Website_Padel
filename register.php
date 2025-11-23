<?php
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $tgl_lahir = $_POST['tgl_lahir'];

    if (empty($nama) || empty($email) || empty($password) || empty($tgl_lahir)) {     // buat validasi
        die('Harap isi semua field.');
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);   // Hash password bang
    try {
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, tgl_lahir) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $email, $hashed_password, $tgl_lahir]);

        $user_id = $pdo->lastInsertId();     //  ID user yang baru dibuat
        $_SESSION['user_id'] = $user_id;          // Langsung loginkan user
        $_SESSION['nama'] = $nama;
        $_SESSION['role'] = 'user'; 

        header("Location: index.php");      //ngarahin ke halaman utama loh ya
        exit();

    } catch (PDOException $e) {
        // ngcek jika email udah ada
        if ($e->errorInfo[1] == 1062) {
            die('Email sudah terdaftar. <a href="login.php">Kembali</a>');
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
?>