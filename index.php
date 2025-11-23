<?php require 'auth_admin.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-dark text-white">
    <nav class="navbar navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="#">ADMIN PADELIN.COM</a>
            <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
        <p>Ini adalah menu untuk admin, mohon untuk teliti dan hati-hati dalam prosesnya ya min!! </p>
        
        <a href="manage_events.php" class="btn btn-success">Kelola Event & Jadwal</a>
        <hr>

        <h3 class="mt-4">Daftar Pendaftar (Semua Event)</h3>
        <div class="table-responsive">
            <table class="table table-dark table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Kategori</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT r.id, u.nama, u.email, e.nama_event, s.nama_kategori, r.status_pembayaran
                        FROM registrations r
                        JOIN users u ON r.user_id = u.id
                        JOIN schedules s ON r.schedule_id = s.id
                        JOIN events e ON s.event_id = e.id
                        ORDER BY r.tgl_registrasi DESC
                    ");
                    while ($row = $stmt->fetch()):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_event']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $row['status_pembayaran'] === 'completed' ? 'success' : 'warning'; ?>">
                                <?php echo $row['status_pembayaran']; ?>
                            </span>
                        </td>
                        <td>
                            <form action="delete_registration.php" method="POST" onsubmit="return confirm('Yakin hapus pendaftar ini?');">
                                <input type="hidden" name="reg_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>