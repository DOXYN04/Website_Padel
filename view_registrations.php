<?php
require 'auth_admin.php'; 

$message = '';// notifikasi dari aksi sebelumnya misalnya kayak : "setelah hapus"
if (isset($_SESSION['admin_message'])) {
    $message = $_SESSION['admin_message'];
    unset($_SESSION['admin_message']); // Hapus pesan setelah ditampilkan
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Lihat Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="index.php">ADMIN PADELIN</a>
            <div>
                <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="manage_events.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-calendar-event"></i> Kelola Event</a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="mb-4"><i class="bi bi-people-fill"></i> Daftar Pendaftar (Semua Event)</h3>

        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card bg-dark border-secondary">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-bordered table-hover">
                        <thead>
                            <tr class="table-active">
                                <th>ID Reg.</th>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Tgl. Daftar</th>
                                <th>Status Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("
                                SELECT 
                                    r.id, 
                                    u.nama, 
                                    u.email, 
                                    e.nama_event, 
                                    s.nama_kategori, 
                                    r.tgl_registrasi,
                                    r.status_pembayaran
                                FROM registrations r
                                JOIN users u ON r.user_id = u.id
                                JOIN schedules s ON r.schedule_id = s.id
                                JOIN events e ON s.event_id = e.id
                                ORDER BY r.tgl_registrasi DESC
                            ");

                            if ($stmt->rowCount() == 0):
                            ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada pendaftar.</td>
                                </tr>
                            <?php
                            endif;
                            
                            while ($row = $stmt->fetch()):
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_event']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                <td><?php echo date("d M Y, H:i", strtotime($row['tgl_registrasi'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $row['status_pembayaran'] === 'completed' ? 'success' : 'warning'; ?>">
                                        <?php echo $row['status_pembayaran']; ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="delete_registration.php" method="POST" onsubmit="return confirm('Yakin hapus pendaftar ini?');">
                                        <input type="hidden" name="reg_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>