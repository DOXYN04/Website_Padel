<?php
require 'config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_GET['reg_id'])) {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit();
} 

$registration_id = $_GET['reg_id'];
$user_id = $_SESSION['user_id'];

try {
                          // Update status pembayaran sesuai dengan user_id biar aman wak                                        
    $stmt = $pdo->prepare("UPDATE registrations SET status_pembayaran = 'completed' WHERE id = ? AND user_id = ?");
    $stmt->execute([$registration_id, $user_id]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>