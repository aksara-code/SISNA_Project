<?php
include '../fungsi/session_config.php'; 
include '../fungsi/koneksi.php'; 

$guru = $_SESSION['guru'];
$nip_guru = $guru['username']; 

$q_guru_cek = mysqli_query($conn, "SELECT role, jabatan FROM guru WHERE username = '$nip_guru'");
$d_guru_cek = mysqli_fetch_assoc($q_guru_cek);
$role_db = $d_guru_cek['role'];
$mapel = $d_guru_cek['jabatan'];

// --- LOGIKA HAK AKSES DAN ROLE ---

$akses_bebas_list = ['Admin', 'KEPALA SEKOLAH', 'BK', 'Operator', 'Satpam'];
$kelas_walian = null;
if (!in_array($role_db, $akses_bebas_list) && $role_db != "Guru") {
    $kelas_walian = $role_db; 
}

// Boolean Logic untuk Role
$is_admin_op  = in_array($role_db, ['Admin', 'Operator']);
$is_kepsek    = ($role_db == 'KEPALA SEKOLAH');
$is_satpam    = ($role_db == 'Satpam');
$is_walikelas = !empty($kelas_walian); 
$is_guru      = (!$is_admin_op && !$is_kepsek && !$is_satpam && !$is_walikelas);

// Gabungkan Guru dan Wali Kelas dalam konteks navigasi ini (karena Wali Kelas juga Guru)
$is_teacher_role = ($is_guru || $is_walikelas);

// --- PENGATURAN LOGIKA MENU & LINK ---

// 1. Tentukan Link Beranda (Saat klik Logo)
if ($is_satpam) {
    $home_link = 'izin_siswa.php'; // Satpam default ke Izin Siswa
} elseif ($is_teacher_role) {
    $home_link = 'data_siswa.php'; // Guru default ke Data Siswa (Request Baru)
} else {
    $home_link = 'dashboard_guru.php'; // Admin/Operator/Kepsek default Dashboard
}

// 2. Tentukan URL Dashboard pada Sidebar
// Jika Satpam, URL Dashboard diarahkan ke izin_siswa.php
$url_dashboard = ($is_satpam) ? 'izin_siswa.php' : 'dashboard_guru.php';

// 3. Logika Tampilan Menu Sidebar
// Dashboard: Hanya untuk Admin, Operator, dan Satpam. Guru TIDAK melihat dashboard.
$show_dashboard = $is_admin_op || $is_satpam || $is_walikelas; 

// Menu Lainnya
$show_kehadiran = $is_admin_op || $is_kepsek || $is_teacher_role;
$show_scan      = $is_admin_op; 
// Menu Izin: Satpam disembunyikan disini karena sudah jadi "Dashboard"
$show_izin      = $is_admin_op || $is_kepsek || $is_teacher_role; 
$show_siswa     = $is_admin_op || $is_kepsek || $is_teacher_role;
$show_rekap     = $is_admin_op || $is_kepsek || $is_teacher_role;

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'SIA SMA N 1 Koba'; ?></title>
  <link rel="icon" href="../img/logo_sma.png" type="image/x-icon">
  <link rel="icon" href="../img/logo_sma.png" type="image/png">
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    
  </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<div class="mobile-nav d-lg-none">
  <div class="d-flex align-items-center gap-2">
    <img src="../img/logo_sma.png" width="30" alt="Logo">
    <span class="fw-bold text-dark">SMA N 1 KOBA</span>
  </div>
  <button class="btn btn-light" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
</div>

<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a href="<?= $home_link; ?>">
      <img src="../img/logo_sma.png" alt="Logo">
      <div>
        <h4>SIA AKADEMIK</h4>
        <small style="opacity: 0.7;">
            <?php 
                if($is_satpam) echo 'Security';
                elseif($is_teacher_role) echo 'Guru Mapel';
                else echo 'SMA Negeri 1 Koba';
            ?>
        </small>
      </div>
    </a>
  </div>

  <div class="nav flex-column">
    
    <?php if ($show_dashboard) : ?>
    <a href="<?= $url_dashboard ?>" class="nav-link <?= (isset($page) && ($page=='dashboard' || ($is_satpam && $page=='izin'))) ? 'active' : '' ?>">
      <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
    </a>
    <?php endif; ?>

    <?php if ($show_kehadiran) : ?>
    <a href="data_absensi.php" class="nav-link <?= (isset($page) && $page=='data_absensi') ? 'active' : '' ?>">
      <i class="bi bi-person-rolodex"></i> <span>Kehadiran Siswa</span>
    </a>
    <?php endif; ?>

    <?php if ($show_scan) : ?>
    <a href="../fungsi/scan_absensi.php" class="nav-link <?= (isset($page) && $page=='scan_fungsi') ? 'active' : '' ?>">
      <i class="bi bi-qr-code"></i> <span>Scan Kehadiran</span>
    </a>
    <a href="scan_absensi.php" class="nav-link <?= (isset($page) && $page=='scan') ? 'active' : '' ?>">
      <i class="bi bi-qr-code-scan"></i> <span>Scan Absen</span>
    </a>
    <?php endif; ?>

    <?php if ($show_izin) : ?>
    <a href="izin_siswa.php" class="nav-link <?= (isset($page) && $page=='izin') ? 'active' : '' ?>">
      <i class="bi bi-envelope-paper"></i> <span>Izin Siswa</span>
    </a>
    <?php endif; ?>

    <?php if ($show_siswa) : ?>
    <a href="data_siswa.php" class="nav-link <?= (isset($page) && $page=='siswa') ? 'active' : '' ?>">
      <i class="bi bi-people-fill"></i> <span>Data Siswa</span>
    </a>
    <?php endif; ?>

    <?php if ($show_rekap) : ?>
    <a href="rekap_absen.php" class="nav-link <?= (isset($page) && $page=='rekap') ? 'active' : '' ?>">
      <i class="bi bi-calendar-check"></i> <span>Rekap Absen</span>
    </a>
    <?php endif; ?>
    <?php if ($show_rekap) : ?>
    <a href="berita.php" class="nav-link <?= (isset($page) && $page=='berita') ? 'active' : '' ?>">
      <i class="bi bi-calendar-check"></i> <span>Buat Berita</span>
    </a>
    <?php endif; ?>

    
    <div style="margin-top: auto;">
      <a href="logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
      </a>
    </div>
  </div>
</nav>

<div class="main-content">