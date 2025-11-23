<?php 
$page_title = 'Pilih Event'; 
require 'templates/header.php'; //manggil header

if ($user_role === 'guest') {
    header("Location: login.php");
    exit();
}
?>

<div class="container mt-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-dark border-secondary text-white">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-success">Daftar Manual</h2>
                    <p class="text-center text-white mb-4">Silakan pilih event dan kategori yang ingin Anda ikuti dari daftar di bawah ini.</p>
                    
                    <form action="daftar.php" method="GET">
                        <div class="mb-3">
                            <label for="schedule_select" class="form-label">Pilih Jadwal Event</label>
                            <select class="form-select" id="schedule_select" name="schedule_id" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <?php
                                // ngambil data jadwal dari DB bang
                                $stmt = $pdo->query("
                                    SELECT s.id, s.nama_kategori, e.nama_event, s.harga 
                                    FROM schedules s
                                    JOIN events e ON s.event_id = e.id
                                    ORDER BY e.nama_event, s.tanggal ASC
                                ");
                                while ($row = $stmt->fetch()):
                                ?>
                                    <option value="<?php echo $row['id']; ?>">
                                        <?php echo htmlspecialchars($row['nama_event'] . ' - ' . $row['nama_kategori'] . ' (Rp ' . number_format($row['harga'], 0, ',', '.') . ')'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg mt-3">Lanjut ke Pendaftaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
require 'templates/footer.php'; 
?>