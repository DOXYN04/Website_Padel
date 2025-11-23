<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Padelin Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #000000 0%, #1a3320 100%); 
        }
        .login-card {
            border: 1px solid #4CAF50; 
            box-shadow: 0 0 20px rgba(76, 175, 80, 0.3); 
            border-radius: 15px; 
        }
    </style>
</head>
<body class="text-white">

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="row w-100 justify-content-center">
            
            <div class="col-12 col-md-8 col-lg-5">

                <div class="card bg-black login-card p-2" id="login-box">
                    <div class="card-body p-4 p-sm-5"> <div class="text-center mb-4">
                            <h1 class="text-success fw-bold"><i class="bi bi-activity"></i> PADELIN</h1>
                            <p class="text-white small">Masuk untuk mulai bertanding</p>
                        </div>
                        <?php if (isset($_GET['error']) && $_GET['error'] == 'salah'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Login Gagal!</strong> Username atau Password Anda salah.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
                        <form action="auth.php" method="POST">
                            <div class="mb-3">
                                <label for="login_email" class="form-label text-success">Email / Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark text-success border-secondary"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control bg-dark text-white border-secondary" id="login_email" name="email_username" placeholder="Masukkan email anda" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="login_password" class="form-label text-success">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark text-success border-secondary"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control bg-dark text-white border-secondary" id="login_password" name="password" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow">MASUK SEKARANG</button>
                            
                            <div class="text-center mt-4">
                                <p class="text-white small">Belum punya akun?</p>
                                <a href="#" id="show-register" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card bg-black login-card p-2 d-none" id="register-box">
                    <div class="card-body p-4 p-sm-5">
                        
                        <div class="text-center mb-4">
                            <h2 class="text-success fw-bold">DAFTAR BARU</h2>
                            <p class="text-white small">Lengkapi data diri Anda</p>
                        </div>

                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-light">Nama Lengkap</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-light">Email</label>
                                <input type="email" class="form-control bg-dark text-white border-secondary" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-light">Password</label>
                                <input type="password" class="form-control bg-dark text-white border-secondary" name="password" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-light">Tanggal Lahir</label>
                                <input type="date" class="form-control bg-dark text-white border-secondary" name="tgl_lahir" required>
                            </div>

                            <button type="submit" class="btn btn-outline-success w-100 py-2 fw-bold">DAFTAR</button>
                            
                            <div class="text-center mt-4">
                                <p class="mb-0 text-muted">Sudah punya akun?</p>
                                <a href="#" id="show-login" class="text-success fw-bold text-decoration-none">Kembali ke Login</a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>