<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sesuaikan path dengan file koneksi PDO Anda
include '../function/connection.php';

if (isset($_POST['btn_login'])) {
    
    $nisn = trim($_POST['nisn']); 
    $password = $_POST['password'];

    // PDO: Prepare dan Execute berdasarkan NISN
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE nisn = :nisn");
    $stmt->execute(['nisn' => $nisn]);
    $data = $stmt->fetch(); // Mengambil data 1 baris

    if ($data) {
        // --- LOGIKA PASSWORD TANGGAL LAHIR ---
        // Asumsi nama kolom di database Anda adalah 'ttl' (atau ganti jadi 'tgl_lahir' jika berbeda)
        // strtotime() membaca YYYY-MM-DD, lalu date('dmy') mengubahnya jadi DDMMYY (2 digit tahun)
        $password_valid = date('dmy', strtotime($data['ttl'])); 
        
        // Cek apakah password yang diinputkan sama dengan format DDMMYY
        if ($password === $password_valid) {
            
            // Regenerasi ID Session untuk keamanan
            session_regenerate_id(true);
            
            $_SESSION['siswa'] = $data;
            header("Location: dashboard_siswa.php");
            exit;
        } else {
            // Sesuaikan pesan error
            $error = "⚠️ Password salah! Gunakan Tgl Lahir (Format: DDMMYY, cth: 120307)";
        }
    } else {
        $error = "❌ NISN tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | SMA Negeri 1 Koba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/login_siswa.css">
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="../img/logo_sma.png" alt="Logo SMA" class="logo">
        </div>
        <h3 class="title">Login Siswa</h3>
        <p class="subtitle">Portal Akademik Siswa</p>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i> <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" name="nisn" class="form-control" placeholder="NISN" required autocomplete="off" autofocus>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Password" required>
                    <span class="input-group-text toggle-password" id="togglePasswordBtn">
                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" name="btn_login" class="btn btn-primary w-100">
                MASUK <i class="bi bi-arrow-right-circle ms-2"></i>
            </button>
        </form>
        <p class="footer-text">&copy; <?= date('Y'); ?> SMA Negeri 1 Koba</p>
    </div>

    <script>
        const togglePasswordBtn = document.querySelector('#togglePasswordBtn');
        const passwordInput = document.querySelector('#passwordInput');
        const toggleIcon = document.querySelector('#toggleIcon');

        togglePasswordBtn.addEventListener('click', function () {
            // Cek tipe saat ini (password atau text)
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ganti Ikon (Mata terbuka / Mata dicoret)
            if (type === 'text') {
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        });
    </script>
</body>
</html>