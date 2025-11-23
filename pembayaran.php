<?php
require 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['reg_id'])) {
    die('Akses dilarang.');
}
$registration_id = $_GET['reg_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="text-center bg-black p-5 rounded border border-success">
            <h2 class="text-success">Selesaikan Pembayaran Anda</h2>
            <p>Silakan scan QR Code di bawah ini untuk membayar.</p>
            
            <img src="assets/img/qr_code_dummy.png" alt="QR Code Pembayaran" class="img-fluid my-4" style="max-width: 300px;">
            
            <p class="mt-3">Setelah selesai, klik tombol konfirmasi di bawah.</p>
            <button id="konfirmasi-bayar" class="btn btn-success btn-lg">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <script>
    document.getElementById('konfirmasi-bayar').addEventListener('click', function() {
        
        // ini buat Loop notifikasi biar ngga hilang kalau milih 'Tidak'
        function tanyaKonfirmasi() {
            var konfirmasi = confirm("Sudah selesai bayar?\n\n(Ini akan menandai pendaftaran Anda sebagai 'Lunas')");

            if (konfirmasi) {
   // kalau milih "iya", bakalan kirim request background untuk update status di Database
                fetch('update_pembayaran.php?reg_id=<?php echo $registration_id; ?>')
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            alert('Terima kasih! Pendaftaran Anda berhasil.');
                            window.location.href = 'index.php'; // Kembali ke Laman Utama
                        } else {
                            alert('Gagal mengupdate status. Coba lagi.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan. Hubungi admin.');
                    });
                
            } else {
                // Jika memilih "tidak", Notifikasi peringatan akan muncul 
                alert('Silakan selesaikan pembayaran Anda terlebih dahulu.');
                setTimeout(tanyaKonfirmasi, 1000);  // Panggil fungsi lagi agar notif muncul terus dengan jeda 1 detik bang
            }
        }
        tanyaKonfirmasi();
    });
    </script>
</body>
</html>