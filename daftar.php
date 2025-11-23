<?php
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {                       // Wajib login wak
    header("Location: login.php");
    exit();
}

if (!isset($_GET['schedule_id']) || empty($_GET['schedule_id'])) {            // Ambil ID jadwal ini wak 
    die('Event tidak ditemukan. <a href="index.php">Kembali</a>');
}

$schedule_id = $_GET['schedule_id'];
$user_id = $_SESSION['user_id'];
$stmt_user = $pdo->prepare("SELECT nama, email, tgl_lahir FROM users WHERE id = ?");           // Ambil data user bang
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch();

 // Ambil data jadwal  bang
$stmt_sched = $pdo->prepare("
    SELECT s.id, s.nama_kategori, s.harga, e.nama_event 
    FROM schedules s 
    JOIN events e ON s.event_id = e.id 
    WHERE s.id = ?
");
$stmt_sched->execute([$schedule_id]);
$schedule = $stmt_sched->fetch();

if (!$schedule) {
    die('Jadwal tidak valid. <a href="index.php">Kembali</a>');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Formulir Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-black border-success">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">Formulir Pendaftaran</h3>
                    </div>
                    <div class="card-body">
                        <h4 class="text-success"><?php echo htmlspecialchars($schedule['nama_event'] . ' - ' . $schedule['nama_kategori']); ?></h4>
                        
                        <form action="proses_daftar.php" method="POST">
                            <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label text-success">Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['nama']); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Email</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Tanggal Lahir</label>
                                <input type="date" class="form-control" value="<?php echo htmlspecialchars($user['tgl_lahir']); ?>" readonly>
                            </div>
                            
                            <hr class="border-secondary">
                            
                            <div class="text-center">
                                <h5 class="text-center text-success mb-4">Total Biaya Pendaftaran:</h5>
                                <h2 class="text-success fw-bold">Rp <?php echo number_format($schedule['harga'], 0, ',', '.'); ?></h2>
                            </div>
                            
                            <button type="submit" class="btn btn-lg btn-success w-100 mt-4">Daftar dan Lanjut Pembayaran</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>