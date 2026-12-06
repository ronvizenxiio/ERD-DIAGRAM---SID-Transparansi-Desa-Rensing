<?php
require_once 'data.php';

$id = $_GET['id'] ?? 'LOG-2026-0186';
$detail = $_SESSION['riwayat'][0];
foreach ($_SESSION['riwayat'] as $item) {
    if ($item['log_id'] === $id) {
        $detail = $item;
        break;
    }
}

$hide_sidebar = true;
$show_dark_footer = true;
$breadcrumb = '<a href="riwayat.php" style="text-decoration:none; color:inherit;">Ruang kerja</a> &nbsp;/&nbsp; Riwayat Aktivitas';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Riwayat aktivitas</h1>
        <p class="page-subtitle">Siapa mengubah apa, kapan, dan mengapa — tercatat dalam satu jejak audit.</p>
    </div>
</div>

<div style="margin-bottom:22px;">
    <span class="badge-ta">Riwayat tidak dapat diubah atau dihapus</span>
</div>

<div class="card" style="padding:32px;">
    <h2 style="font-size:20px; margin-bottom:4px;">Detail perubahan · <?= htmlspecialchars($detail['log_id']) ?></h2>
    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:22px;">
        <?= htmlspecialchars($detail['pengguna']) ?> · <?= htmlspecialchars($detail['jabatan']) ?> · <?= htmlspecialchars($detail['waktu_lengkap']) ?>
    </p>

    <div style="background:var(--surface-muted); border-radius:12px; padding:18px 22px; margin-bottom:14px;">
        <div style="font-size:10.5px; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Realisasi Sebelumnya</div>
        <div style="font-size:22px; font-weight:700;"><?= htmlspecialchars($detail['sebelum']) ?></div>
    </div>

    <div style="background:var(--lime-soft); border-radius:12px; padding:18px 22px; margin-bottom:22px;">
        <div style="font-size:10.5px; font-weight:700; text-transform:uppercase; color:var(--primary-green); margin-bottom:6px;">Realisasi Setelah Perubahan</div>
        <div style="font-size:22px; font-weight:700; color:var(--primary-green);"><?= htmlspecialchars($detail['sesudah']) ?></div>
    </div>

    <div style="margin-bottom:16px;">
        <div style="font-size:10.5px; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Alasan Perubahan</div>
        <p style="font-size:14px;"><?= htmlspecialchars($detail['alasan']) ?></p>
    </div>

    <div style="font-size:12px; color:var(--primary-green); font-weight:500;">
        <?= htmlspecialchars($detail['meta']) ?>
    </div>
</div>

<a href="riwayat.php" class="btn-primary btn-block" style="padding:14px; margin-bottom:24px;">Kembali</a>

<?php include 'layout_footer.php'; ?>