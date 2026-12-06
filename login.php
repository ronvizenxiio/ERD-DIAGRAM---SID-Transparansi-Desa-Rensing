<?php
require_once 'data.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username !== '' && $password !== '') {
        $_SESSION['user']['nama'] = ucwords(str_replace(['_', '.'], ' ', $username));
        $_SESSION['user']['logged_in'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Masukkan username dan kata sandi staf desa.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Panel Admin — Desa Rensing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-split">
    <div class="login-left">
        <div>
            <div class="brand-title">Rensing</div>
            <div class="brand-subtitle">Transparansi Desa</div>
        </div>

        <div class="login-hero">
            <h1>Kelola dengan aman. Bangun kepercayaan.</h1>
            <p>Ruang kerja staf desa untuk menjaga informasi anggaran tetap akurat, terbuka, dan terkini.</p>

            <div class="audit-callout" style="max-width: 390px; padding: 20px;">
                <h4>Setiap perubahan punya jejak.</h4>
                <p>Identitas staf, waktu, dan alasan perubahan tersimpan dalam riwayat aktivitas.</p>
            </div>
        </div>

        <div style="font-size:12px; color:#9AB0A7;">
            Khusus staf berwenang · Pemerintah Desa Rensing
        </div>
    </div>

    <div class="login-right">
        <div>
            <a href="index.php" class="action-link">← Kembali ke halaman publik</a>
        </div>

        <div class="login-form-box">
            <h2 style="font-size:28px; margin-bottom:6px;">Selamat datang kembali</h2>
            <p style="color:var(--text-muted); margin-bottom:28px;">Masuk untuk mengelola informasi Desa Rensing.</p>

            <?php if ($error): ?>
                <div style="background:#FEE2E2; color:#991B1B; padding:10px 14px; border-radius:8px; margin-bottom:16px;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="Roni Samudra" required>
                </div>

                <div class="form-group">
                    <label>Kata sandi</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="loginPass" class="form-control" placeholder="Masukkan kata sandi" value="rensing2026" required>
                        <button type="button" onclick="togglePassword()" id="btnTogglePass"
                                style="position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--primary-green); font-weight:600; cursor:pointer;">
                            Lihat
                        </button>
                    </div>
                </div>

                <div style="margin-bottom:22px;">
                    <a href="#" onclick="alert('Silakan hubungi Sekretaris Desa atau Admin Utama untuk reset akses.'); return false;"
                       style="font-size:12.5px; color:#2563EB; text-decoration:none;">
                        Hubungi pengelola jika Anda lupa akses akun.
                    </a>
                </div>

                <button type="submit" class="btn-primary btn-block" style="padding:13px;">
                    Masuk ke panel admin →
                </button>
            </form>

            <p style="font-size:11.5px; color:var(--text-muted); margin-top:18px; line-height:1.5;">
                Akses hanya untuk staf desa yang berwenang.<br>
                Jangan bagikan username dan kata sandi Anda.
            </p>
        </div>

        <div style="font-size:12px; color:var(--text-muted);">
            © 2026 Pemerintah Desa Rensing
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>