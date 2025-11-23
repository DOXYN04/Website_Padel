<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// Buat NgeCek data user dari session kalau misalnya ada
$user_id = $_SESSION['user_id'] ?? null;
$nama_user = $_SESSION['nama'] ?? 'Guest';
$user_role = $_SESSION['role'] ?? 'guest';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo $page_title ?? 'Padelin Club'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <nav id="navbarUtama" class="navbar navbar-expand-lg navbar-dark bg-black sticky-top">
        <div class="container">
            
            <a class="navbar-brand text-success fw-bold" href="index.php">PADELIN.COM</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <?php if ($user_role === 'user'): ?>
<li class="nav-item"><a class="nav-link" href="index.php#menu">Menu</a></li>
<li class="nav-item"><a class="nav-link" href="pilih_event.php">Daftar</a></li>
<li class="nav-item"><a class="nav-link" href="index.php#tentang-kami">Tentang Kami</a></li>
<li class="nav-item"><a class="nav-link" href="bantuan.php">Bantuan</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($nama_user); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-item" href="index.php#menu">Event Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </li>

                    <?php elseif ($user_role === 'admin'):  ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/view_registrations.php"><i class="bi bi-people-fill"></i> Pendaftar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/manage_events.php"><i class="bi bi-calendar-event"></i> Kelola Event</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger btn-sm ms-2" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout (<?php echo htmlspecialchars($nama_user); ?>)
                            </a>
                        </li>

                    <?php else:  ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm ms-2" href="login.php#register-box">Daftar Sekarang</a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>
    
    <main>