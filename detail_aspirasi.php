<?php
require_once 'data.php';

$kode = $_GET['kode'] ?? 'RSG-2026-0042';
$target_idx = 0;
foreach ($_SESSION['aspirasi'] as $idx => $a) {
    if ($a['kode'] === $kode) {
        $target_idx = $idx;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status_baru = $_POST['status'];
    $tanggapan = trim($_POST['tanggapan']);
    $status_lama = $_SESSION['aspirasi'][$target_idx]['status'];

    $_SESSION['aspirasi'][$target_idx]['status'] = $status_baru;
    $_SESSION['aspirasi'][$target_idx]['tanggapan'] = $tanggapan;

    catatRiwayat('Tindak lanjut aspirasi', $_SESSION['aspirasi'][$target_idx]['kode'], $status_lama, $status_baru, $tanggapan ?: 'Pembaruan status penanganan aspirasi');
    header('Location: aspirasi.php');
    exit;
}

$aspirasi = $_SESSION['aspirasi'][$target_idx];
$hide_sidebar = true;
$show_dark_footer = true;
$breadcrumb = '<a href="aspirasi.php" style="text-decoration:none; color:inherit;">Ruang kerja</a> &nbsp;/&nbsp; Aspirasi warga';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Aspirasi warga</h1>
        <p class="page-subtitle">Dengarkan masukan, tindak lanjuti, dan jaga kepercayaan warga.</p>
    </div>
    <a href="aspirasi.php" class="btn-outline">← Kembali ke kotak masuk</a>
</div>

<div class="card" style="padding:32px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <span class="badge-ta"><?= htmlspecialchars($aspirasi['kode']) ?></span>
        <span class="badge-status badge-proses" style="margin:0;">
            <?= $aspirasi['status'] === 'Baru' ? 'Belum ditinjau' : htmlspecialchars($aspirasi['status']) ?>
        </span>
    </div>

    <h2 style="font-size:24px; line-height:1.3; margin-bottom:8px; max-width:480px;">
        <?= htmlspecialchars($aspirasi['judul_lengkap']) ?>
    </h2>
    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:20px;">
        <?= htmlspecialchars($aspirasi['kategori']) ?> · Diterima <?= htmlspecialchars($aspirasi['waktu_lengkap']) ?>
    </p>

    <div style="background:var(--surface-muted); border-radius:12px; padding:16px 20px; margin-bottom:22px;">
        <strong>Pengirim: <?= htmlspecialchars($aspirasi['pengirim']) ?></strong>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
            Kontak: <?= htmlspecialchars($aspirasi['kontak']) ?> · Hanya terlihat oleh staf desa
        </div>
    </div>

    <div style="font-size:14.5px; line-height:1.7; white-space:pre-line; padding-bottom:24px; border-bottom:1px solid var(--border-color); margin-bottom:24px;">
        <?= htmlspecialchars($aspirasi['isi']) ?>
    </div>

    <h3 style="font-size:17px; margin-bottom:16px;">Tindak lanjut aspirasi</h3>
    <form method="POST">
        <div class="form-group" style="max-width:240px;">
            <label>Status penanganan</label>
            <select name="status" class="select-box">
                <option value="Baru" <?= $aspirasi['status'] === 'Baru' ? 'selected' : '' ?>>Belum ditinjau</option>
                <option value="Ditindaklanjuti" <?= $aspirasi['status'] === 'Ditindaklanjuti' ? 'selected' : '' ?>>Ditindaklanjuti</option>
                <option value="Selesai" <?= $aspirasi['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggapan pengelola</label>
            <textarea name="tanggapan" rows="4" class="form-control" style="background:#fff;"><?= htmlspecialchars($aspirasi['tanggapan']) ?></textarea>
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">Draf tanggapan · Akan tercatat dalam riwayat publik</div>
        </div>

        <button type="submit" class="btn-primary" style="min-width:220px;">Simpan tindak lanjut</button>
    </form>
</div>

<?php include 'layout_footer.php'; ?>