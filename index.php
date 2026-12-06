<?php
require_once 'data.php';

$total_alokasi = array_sum(array_column($_SESSION['anggaran'], 'alokasi'));
$total_realisasi = array_sum(array_column($_SESSION['anggaran'], 'realisasi'));
$sisa_anggaran = $total_alokasi - $total_realisasi;
$persen_serap = $total_alokasi > 0 ? round(($total_realisasi / $total_alokasi) * 100) : 0;

$aspirasi_baru = count(array_filter($_SESSION['aspirasi'], fn($a) => $a['status'] === 'Baru'));
$program_berjalan = count(array_filter($_SESSION['program'], fn($p) => $p['progres'] > 0 && $p['progres'] < 100));

$active_menu = 'dashboard';
$breadcrumb = 'Ruang kerja &nbsp;/&nbsp; Dashboard Admin';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Hallo pak <?= htmlspecialchars($_SESSION['user']['nama']) ?></h1>
        <p class="page-subtitle">Berikut perkembangan anggaran dan program Desa Rensing hari ini.</p>
    </div>
</div>

<div class="info-banner">
    <span>✓ &nbsp; Informasi publik diperbarui 12 Nov 2026, 09.42 WITA</span>
    <a href="anggaran.php" class="action-link">Lihat halaman publik ↗</a>
</div>

<!-- 4 KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total anggaran</div>
        <div class="kpi-value"><?= formatJuta($total_alokasi) ?></div>
        <div class="kpi-sub"><?= count($_SESSION['anggaran']) ?> bidang anggaran</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Dana terealisasi</div>
        <div class="kpi-value"><?= formatJuta($total_realisasi) ?></div>
        <div class="kpi-sub"><?= $persen_serap ?>% dari total anggaran</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Program desa</div>
        <div class="kpi-value"><?= count($_SESSION['program']) ?> program</div>
        <div class="kpi-sub">7 selesai · 4 berjalan · 1 rencana</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Aspirasi baru</div>
        <div class="kpi-value"><?= $aspirasi_baru ?> aspirasi</div>
        <div class="kpi-sub"><?= count($_SESSION['aspirasi']) ?> total aspirasi warga</div>
    </div>
</div>

<!-- Realisasi Anggaran Per Bidang -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Realisasi anggaran per bidang</h3>
        <div style="display:flex; gap:48px; font-size:12px;">
            <span style="color:var(--primary-green); font-weight:600;">Realisasi</span>
            <span style="color:var(--text-muted);">Alokasi</span>
        </div>
    </div>

    <?php foreach ($_SESSION['anggaran'] as $item): 
        $pct = $item['alokasi'] > 0 ? min(100, round(($item['realisasi'] / $item['alokasi']) * 100)) : 0;
    ?>
    <div class="progress-row">
        <div style="font-weight:500;"><?= htmlspecialchars($item['bidang']) ?></div>
        <div class="progress-track">
            <div class="progress-fill" style="width: <?= $pct ?>%;"></div>
        </div>
        <div style="font-weight:600; text-align:right;"><?= formatJuta($item['realisasi']) ?></div>
        <div style="color:var(--text-muted); text-align:right;"><?= formatJuta($item['alokasi']) ?></div>
    </div>
    <?php endforeach; ?>

    <p style="font-size:12px; color:var(--text-muted); margin-top:16px;">
        <?= $persen_serap ?>% terserap · <?= formatJuta($sisa_anggaran) ?> belum terealisasi
    </p>
</div>

<!-- Pantauan Program -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pantauan program</h3>
        <a href="program.php" class="action-link">Kelola program ↗</a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Program</th>
                <th>Anggaran</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($_SESSION['program'], 0, 3) as $prog): ?>
            <tr>
                <td><strong><?= htmlspecialchars($prog['nama']) ?></strong></td>
                <td style="color:var(--text-muted);"><?= formatJuta($prog['anggaran']) ?></td>
                <td style="color:var(--primary-green); font-weight:700;"><?= $prog['progres'] ?>%</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="font-size:12px; color:var(--text-muted); margin-top:12px;">Menampilkan 3 dari <?= count($_SESSION['program']) ?> program</p>
</div>

<!-- Perlu Ditindaklanjuti -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Perlu ditindaklanjuti</h3>
    </div>
    <div style="display:flex; flex-direction:column; gap:18px;">
        <div style="display:flex; align-items:center; gap:20px;">
            <div style="font-size:24px; font-weight:700; color:var(--primary-green); width:36px;">0<?= $aspirasi_baru ?></div>
            <div>
                <div style="font-weight:600;">Aspirasi belum ditinjau</div>
                <a href="aspirasi.php?status=Baru" class="action-link" style="font-size:12px;">Tinjau masukan warga →</a>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:20px;">
            <div style="font-size:24px; font-weight:700; color:var(--primary-green); width:36px;">0<?= $program_berjalan ?></div>
            <div>
                <div style="font-weight:600;">Program sedang berjalan</div>
                <a href="program.php" class="action-link" style="font-size:12px;">Perbarui progres fisik →</a>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:20px;">
            <div style="font-size:24px; font-weight:700; color:var(--primary-green); width:36px;">0<?= count($_SESSION['laporan']) ?></div>
            <div>
                <div style="font-weight:600;">Laporan tersedia publik</div>
                <a href="program.php#dokumen" class="action-link" style="font-size:12px;">Kelola dokumen PDF →</a>
            </div>
        </div>
    </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Aktivitas terbaru</h3>
    </div>
    <div style="display:flex; flex-direction:column; gap:16px; margin-bottom:16px;">
        <?php foreach (array_slice($_SESSION['riwayat'], 0, 3) as $log): ?>
        <div style="display:flex; gap:24px;">
            <div style="font-size:12px; color:var(--text-muted); width:68px;"><?= explode('·', $log['waktu'])[1] ?? $log['waktu'] ?></div>
            <div>
                <div style="font-weight:600;"><?= htmlspecialchars($log['pengguna']) ?> — <?= htmlspecialchars($log['tindakan']) ?></div>
                <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($log['objek']) ?> · <?= htmlspecialchars($log['sebelum']) ?> → <?= htmlspecialchars($log['sesudah']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <a href="riwayat.php" class="action-link">Lihat riwayat lengkap →</a>
</div>

<?php include 'layout_footer.php'; ?>