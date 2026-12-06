<?php
// Variabel $active_menu & $breadcrumb diset sebelum include file ini
$hide_sidebar = $hide_sidebar ?? false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rensing — Panel Pengelola Desa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-layout">
    <?php if (!$hide_sidebar): ?>
    <aside class="sidebar">
        <div>
            <div class="brand-title">rensing</div>
            <div class="brand-subtitle">Panel Pengelola Desa</div>

            <div class="nav-section-label">Ruang Kerja</div>
            <ul class="nav-menu">
                <li class="nav-item <?= $active_menu === 'dashboard' ? 'active' : '' ?>">
                    <a href="index.php"><span class="nav-num">01</span> Dashboard</a>
                </li>
                <li class="nav-item <?= $active_menu === 'anggaran' ? 'active' : '' ?>">
                    <a href="anggaran.php"><span class="nav-num">02</span> Data anggaran</a>
                </li>
                <li class="nav-item <?= $active_menu === 'program' ? 'active' : '' ?>">
                    <a href="program.php"><span class="nav-num">03</span> Program & laporan</a>
                </li>
                <li class="nav-item <?= $active_menu === 'aspirasi' ? 'active' : '' ?>">
                    <a href="aspirasi.php"><span class="nav-num">04</span> Aspirasi warga</a>
                </li>
                <li class="nav-item <?= $active_menu === 'riwayat' ? 'active' : '' ?>">
                    <a href="riwayat.php"><span class="nav-num">05</span> Riwayat aktivitas</a>
                </li>
            </ul>
        </div>

        <div class="sidebar-bottom">
            <div class="audit-callout">
                <h4>Jejak yang jelas.</h4>
                <p>Setiap perubahan wajib memiliki alasan dan tercatat dalam riwayat.</p>
            </div>
            <div class="sidebar-links">
                <a href="index.php" class="link-public">Lihat halaman publik ↗</a>
                <a href="login.php" class="link-logout">Keluar dari akun →</a>
            </div>
        </div>
    </aside>
    <?php endif; ?>

    <div class="main-wrapper <?= $hide_sidebar ? 'full-width' : '' ?>">
        <header class="topbar">
            <div class="breadcrumb"><?= $breadcrumb ?? 'Ruang kerja' ?></div>
            <div class="topbar-right">
                <span class="badge-ta">Tahun Anggaran 2026</span>
                <div class="user-profile">
                    <div class="name"><?= htmlspecialchars($_SESSION['user']['nama']) ?></div>
                    <div class="role"><?= htmlspecialchars($_SESSION['user']['jabatan']) ?></div>
                </div>
            </div>
        </header>
        <main class="content-area">