<?php
require 'config/db.php';
// memastikan biar cuman user yang udah login baru bisa masuk ke halaman ini
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Akses dilarang.');
}
$user_id = $_SESSION['user_id'];
$schedule_id = $_POST['schedule_id'];
$stmt_check = $pdo->prepare("SELECT id FROM registrations WHERE user_id = ? AND schedule_id = ?"); // Ini buat cek apakah user udah daftar event ini sebelumnya
$stmt_check->execute([$user_id, $schedule_id]);
if ($stmt_check->fetch()) {
    die('Anda sudah terdaftar di event ini. <a href="index.php">Kembali</a>');
}
// ini buat masukkin data pendaftaran
try {
    $stmt = $pdo->prepare("INSERT INTO registrations (user_id, schedule_id, status_pembayaran) VALUES (?, ?, 'pending')");
    $stmt->execute([$user_id, $schedule_id]);
    $registration_id = $pdo->lastInsertId();

    header("Location: pembayaran.php?reg_id=" . $registration_id);  // buat ngarahin ke halaman pembayaran
    exit();
    
} catch (PDOException $e) {
    die("Error saat mendaftar: " . $e->getMessage());
}
?>