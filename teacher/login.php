<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include '../function/connection.php';

    // --- FUNGSI BANTUAN UNTUK MENENTUKAN HALAMAN TUJUAN ---
    function get_redirect_url($role) {
        switch ($role) {
            case 'Satpam':
                return 'izin_siswa.php';
            case 'Admin':
            case 'KEPALA SEKOLAH':
            case 'BK':
            case 'Operator':
                return 'dashboard_guru.php';
            case 'Guru':
                return 'data_absensi.php'; // Default guru mapel
            default:
                // Logika untuk Wali Kelas (role berisi nama kelas)
                if (!empty($role)) {
                    return 'dashboard_guru.php';
                }
                return 'data_absensi.php'; // Fallback
        }
    }

    // --- LOGIKA 1: CEK COOKIE (AUTO LOGIN) ---
    if (!isset($_SESSION['guru']) && isset($_COOKIE['ingat_saya'])) {
        $token = $_COOKIE['ingat_saya'];
        
        // PDO: Prepare dan Execute
        $stmt_cookie = $pdo->prepare("SELECT * FROM guru WHERE remember_token = :token");
        $stmt_cookie->execute(['token' => $token]);
        
        // PDO: Fetch data (sudah otomatis array associative karena setting di connection.php)
        $guru = $stmt_cookie->fetch();

        if ($guru) {
            $_SESSION['guru'] = $guru; 
            
            $tujuan = get_redirect_url($guru['role']);
            header("Location: $tujuan");
            exit;
        }
    }

    // Jika sudah login melalui session, tentukan arah redirect sesuai role
    if (isset($_SESSION['guru'])) {
        $tujuan = get_redirect_url($_SESSION['guru']['role']);
        header("Location: $tujuan");
        exit;
    }

    // --- LOGIKA 2: PROSES LOGIN MANUAL ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Ambil input dan bersihkan
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']); 

        // PDO: Prepare dan Execute (Cari user berdasarkan username saja)
        $stmt = $pdo->prepare("SELECT * FROM guru WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $guru = $stmt->fetch();

        if ($guru) {
            // PENTING: Gunakan password_verify jika password di database sudah di-hash.
            // Saat ini masih menggunakan plain-text / perbandingan langsung
            if ($password === $guru['password']) {
                
                // Regenerasi ID Session
                session_regenerate_id(true);
                
                // --- FITUR REMEMBER ME ---
                if ($remember) {
                    $token = bin2hex(random_bytes(32)); 
                    $id_guru = $guru['id_guru']; 
                    
                    // PDO: Update token
                    $update_token = $pdo->prepare("UPDATE guru SET remember_token = :token WHERE id_guru = :id_guru");
                    $update_token->execute([
                        'token' => $token,
                        'id_guru' => $id_guru
                    ]);

                    // Deteksi otomatis apakah web menggunakan HTTPS
                    $is_secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
                    setcookie('ingat_saya', $token, time() + (86400 * 30), "/", "", $is_secure, true);
                }

                // Simpan data ke session
                $_SESSION['guru'] = $guru;

                // --- TENTUKAN REDIRECT SESUAI ROLE ---
                $tujuan = get_redirect_url($guru['role']);
                header("Location: $tujuan");
                exit;

            } else {
                $error = "Username atau password salah!";
            }
        } else {
            $error = "Username atau password salah!";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru | SMA Negeri 1 Koba</title>
    <link rel="icon" href="../img/logo_sma.png" type="image/x-icon">
    <link rel="icon" href="../img/logo_sma.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="../img/logo_sma.png" alt="Logo SMA Negeri 1 Koba" class="logo">
        </div>
        
        <h3 class="title">Login Guru</h3>
        <p class="subtitle">Sistem Informasi SMA Negeri 1 Koba</p>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label visually-hidden">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" id="username" class="form-control" style="border-radius: 0 10px 10px 0; border-right: 1px solid #ced4da;" placeholder="Username" required autocomplete="off" autofocus>
                </div>
            </div>

            <div class="mb-2">
                <label for="password" class="form-label visually-hidden">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <span class="input-group-text toggle-password" id="togglePassword" style="cursor: pointer;">
                        <i class="bi bi-eye" id="iconEye"></i>
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Ingat Saya
                    </label>
                </div>
                <div class="form-text mt-0" style="font-size: 0.75rem;">
                    Password: Tgl Lahir (hhbbtttt)
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                MASUK <i class="bi bi-box-arrow-in-right ms-2"></i>
            </button>
        </form>

        <p class="footer-text mt-4 text-center text-muted" style="font-size: 0.85rem;">
            &copy; <?= date('Y'); ?> Tim IT SMAN 1 Koba.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const iconEye = document.querySelector('#iconEye');

        togglePassword.addEventListener('click', function () {
            // Toggle tipe attribute (password <-> text)
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon (eye <-> eye-slash)
            if (type === 'text') {
                iconEye.classList.remove('bi-eye');
                iconEye.classList.add('bi-eye-slash');
            } else {
                iconEye.classList.remove('bi-eye-slash');
                iconEye.classList.add('bi-eye');
            }
        });
    </script>
</body>
</html>