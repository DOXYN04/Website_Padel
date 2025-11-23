<?php
require 'auth_admin.php';
$message = '';
$message_type = 'success'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // POST untuk Menangani Aksi Form
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {

                case 'add_event': // case untuk menambah event baru
                    $nama_event = $_POST['nama_event'];
                    $deskripsi = $_POST['deskripsi'];
                    $gambar_nama = 'default.jpg'; // Gambar default jika upload gambar gagal

                    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                        $target_dir = "../assets/img/"; // ini untuk mengarahkan file yang diuploud ke folder img
                        $gambar_nama = time() . '_' . basename($_FILES["gambar"]["name"]);  // untuk memastikan nama file unik dan  menghindari tumpang tindih
                        $target_file = $target_dir . $gambar_nama;

                        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {  // memindahkan file yang di-upload
                            throw new Exception("Gagal meng-upload gambar.");
                        }
                    }

                    $stmt = $pdo->prepare("INSERT INTO events (nama_event, deskripsi, gambar) VALUES (?, ?, ?)");
                    $stmt->execute([$nama_event, $deskripsi, $gambar_nama]);
                    $message = "Event baru berhasil ditambahkan!";
                    break;

                case 'add_schedule':  // case untuk menambah jadwal baru
                    $stmt = $pdo->prepare("INSERT INTO schedules (event_id, nama_kategori, tanggal, harga, lokasi) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['event_id'],
                        $_POST['nama_kategori'],
                        $_POST['tanggal'],
                        $_POST['harga'],
                        $_POST['lokasi']
                    ]);
                    $message = "Jadwal baru berhasil ditambahkan!";
                    break;
    
                case 'delete_event': // case untuk menghapus event beserta jadwalnya
                    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
                    $stmt->execute([$_POST['event_id']]);
                    $message = "Event (dan semua jadwalnya) berhasil dihapus!";
                    break;

                case 'delete_schedule': // case untuk menghapus jadwal tertentu
                    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = ?");
                    $stmt->execute([$_POST['schedule_id']]);
                    $message = "Jadwal berhasil dihapus.";
                    break;
            }
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $message_type = 'danger';
    }
}

$events = $pdo->query("SELECT * FROM events ORDER BY id DESC")->fetchAll(); // Ambil semua event yang ada untuk ditampilkan di halaman
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Kelola Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-dark text-white">
    <nav class="navbar navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="index.php">ADMIN PADELIN</a>
            <div>
                <a href="index.php" class="btn btn-outline-secondary btn-sm">Dashboard Pendaftar</a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card bg-black border-success mb-4">
                    <div class="card-header bg-success text-white">
                        <h5><i class="bi bi-calendar-plus"></i> Tambah Event Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="manage_events.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="add_event">
                            <div class="mb-3">
                                <label class="form-label text-success">Nama Event</label>
                                <input type="text" name="nama_event" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Deskripsi Singkat</label>
                                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Gambar/Poster (cth: event1.jpg)</label>
                                <input type="file" name="gambar" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Simpan Event</button>
                        </form>
                    </div>
                </div>

                <div class="card bg-black border-secondary">
                    <div class="card-header">
                        <h5 class="text-success"><i class="bi bi-clock-plus"></i> Tambah Jadwal Kategori</h5>
                    </div>
                    <div class="card-body">
                        <form action="manage_events.php" method="POST">
                            <input type="hidden" name="action" value="add_schedule">
                            <div class="mb-3">
                                <label class="form-label text-success">Pilih Event Induk</label>
                                <select name="event_id" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih Event --</option>
                                    <?php foreach ($events as $event): ?>
                                        <option value="<?php echo $event['id']; ?>">
                                            <?php echo htmlspecialchars($event['nama_event']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Nama Kategori (cth: Ganda Putra)</label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Harga (cth: 500000)</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-success">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-outline-success w-100">Simpan Jadwal</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h3><i class="bi bi-list-ul"></i> Daftar Event & Jadwal Saat Ini</h3>
                
                <?php if (empty($events)): ?>
                    <p class="text-muted">Belum ada event yang ditambahkan.</p>
                <?php endif; ?>

                <?php foreach ($events as $event): ?>
                    <div class="card bg-dark border-secondary mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h4 class="text-success"><?php echo htmlspecialchars($event['nama_event']); ?></h4>
                                    <p class="text-light"><?php echo htmlspecialchars($event['deskripsi']); ?></p>
                                </div>
                                <form action="manage_events.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus event ini? SEMUA jadwal di dalamnya akan ikut terhapus!');">
                                    <input type="hidden" name="action" value="delete_event">
                                    <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Event</button>
                                </form>
                            </div>
                            
                            <hr class="border-secondary">
                            <h5 class= "card-text text-white">Jadwal Kategori:</h5>
                            
                            <?php
                            $stmt_sched = $pdo->prepare("SELECT * FROM schedules WHERE event_id = ? ORDER BY tanggal ASC"); // Ambil jadwal untuk event ini
                            $stmt_sched->execute([$event['id']]);
                            $schedules = $stmt_sched->fetchAll();
                            ?>

                            <?php if (empty($schedules)): ?>
                                <p class="card-text text-white">Belum ada jadwal untuk event ini.</p>
                            <?php else: ?>
                                <table class="table table-dark table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Kategori</th>
                                            <th>Tanggal</th>
                                            <th>Harga</th>
                                            <th>Lokasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($schedules as $schedule): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($schedule['nama_kategori']); ?></td>
                                            <td><?php echo date("d M Y", strtotime($schedule['tanggal'])); ?></td>
                                            <td>Rp <?php echo number_format($schedule['harga']); ?></td>
                                            <td><?php echo htmlspecialchars($schedule['lokasi']); ?></td>
                                            <td>
                                                <form action="manage_events.php" method="POST" onsubmit="return confirm('Yakin hapus jadwal ini?');">
                                                    <input type="hidden" name="action" value="delete_schedule">
                                                    <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>