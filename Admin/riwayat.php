<?php
require_once 'data.php';

$filter_staf = $_GET['staf'] ?? '';
$filter_tindakan = $_GET['tindakan'] ?? '';

$logs = array_filter($_SESSION['riwayat'], function ($row) use ($filter_staf, $filter_tindakan) {
    if ($filter_staf && $row['pengguna'] !== $filter_staf) return false;
    if ($filter_tindakan && $row['tindakan'] !== $filter_tindakan) return false;
    return true;
});

$active_menu = 'riwayat';
$breadcrumb = 'Ruang kerja &nbsp;/&nbsp; Riwayat Aktivitas';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat aktivitas</h1>
        <p class="page-subtitle">Siapa mengubah apa, kapan, dan mengapa — tercatat dalam satu jejak audit.</p>
    </div>
</div>

<div style="margin-bottom:20px;">
    <span class="badge-ta">Riwayat tidak dapat diubah atau dihapus</span>
</div>

<!-- Filter Bar -->
<form method="GET" style="display:grid; grid-template-columns: repeat(3, 1fr) 200px; gap:16px; align-items:end; margin-bottom:24px;">
    <div>
        <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Rentang waktu</label>
        <select name="waktu" class="select-box">
            <option>01 Nov - 12 Nov</option>
            <option>Bulan Ini (Nov 2026)</option>
        </select>
    </div>
    <div>
        <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Pengguna</label>
        <select name="staf" class="select-box">
            <option value="">Semua Staf</option>
            <option value="Roni Samudra" <?= $filter_staf === 'Roni Samudra' ? 'selected' : '' ?>>Roni Samudra</option>
            <option value="Sam Natama" <?= $filter_staf === 'Sam Natama' ? 'selected' : '' ?>>Sam Natama</option>
        </select>
    </div>
    <div>
        <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Tindakan</label>
        <select name="tindakan" class="select-box">
            <option value="">Semua Tindakan</option>
            <option value="Ubah anggaran" <?= $filter_tindakan === 'Ubah anggaran' ? 'selected' : '' ?>>Ubah anggaran</option>
            <option value="Ubah progres" <?= $filter_tindakan === 'Ubah progres' ? 'selected' : '' ?>>Ubah progres</option>
            <option value="Unggah laporan" <?= $filter_tindakan === 'Unggah laporan' ? 'selected' : '' ?>>Unggah laporan</option>
        </select>
    </div>
    <button type="submit" class="btn-dark">Terapkan filter</button>
</form>

<!-- Tabel Audit -->
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu (WITA)</th>
                <th>Pengguna</th>
                <th>Tindakan</th>
                <th>Objek data</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td style="color:var(--text-muted);"><?= htmlspecialchars($log['waktu']) ?></td>
                <td><strong><?= htmlspecialchars($log['pengguna']) ?></strong></td>
                <td><?= htmlspecialchars($log['tindakan']) ?></td>
                <td><?= htmlspecialchars($log['objek']) ?></td>
                <td>
                    <a href="detail_riwayat.php?id=<?= urlencode($log['log_id']) ?>" class="action-link">Lihat →</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="font-size:12px; color:var(--text-muted); margin-top:16px;">
        Menampilkan <?= count($logs) ?> aktivitas terbaru
    </p>
</div>

<?php include 'layout_footer.php'; ?>