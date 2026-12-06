<?php
require_once 'data.php';

// Proses CRUD Anggaran dengan Pencatatan Alasan Wajib
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $alasan = trim($_POST['alasan'] ?? 'Pembaruan data anggaran desa');

    if ($aksi === 'tambah') {
        $bidang = htmlspecialchars($_POST['bidang']);
        $alokasi = (int)$_POST['alokasi'];
        $realisasi = (int)$_POST['realisasi'];
        $_SESSION['anggaran'][] = [
            'id' => time(),
            'bidang' => $bidang,
            'alokasi' => $alokasi,
            'realisasi' => $realisasi
        ];
        catatRiwayat('Tambah anggaran', "Bidang · $bidang", 'Rp0', formatRp($realisasi), $alasan);
    } elseif ($aksi === 'ubah') {
        $id = (int)$_POST['id'];
        $alokasi_baru = (int)$_POST['alokasi'];
        $realisasi_baru = (int)$_POST['realisasi'];
        foreach ($_SESSION['anggaran'] as &$row) {
            if ($row['id'] === $id) {
                $lama = formatRp($row['realisasi']);
                $row['alokasi'] = $alokasi_baru;
                $row['realisasi'] = $realisasi_baru;
                catatRiwayat('Ubah anggaran', "Realisasi · {$row['bidang']}", $lama, formatRp($realisasi_baru), $alasan);
                break;
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = (int)$_POST['id'];
        foreach ($_SESSION['anggaran'] as $idx => $row) {
            if ($row['id'] === $id) {
                catatRiwayat('Hapus anggaran', "Bidang · {$row['bidang']}", formatRp($row['realisasi']), 'Dihapus', $alasan);
                unset($_SESSION['anggaran'][$idx]);
                $_SESSION['anggaran'] = array_values($_SESSION['anggaran']);
                break;
            }
        }
    }
    header('Location: anggaran.php');
    exit;
}

$total_alokasi = array_sum(array_column($_SESSION['anggaran'], 'alokasi'));
$total_realisasi = array_sum(array_column($_SESSION['anggaran'], 'realisasi'));
$sisa = $total_alokasi - $total_realisasi;
$serapan = $total_alokasi > 0 ? round(($total_realisasi / $total_alokasi) * 100) : 0;

$active_menu = 'anggaran';
$breadcrumb = 'Ruang kerja &nbsp;/&nbsp; Data Anggaran';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelola anggaran</h1>
        <p class="page-subtitle">Kelola alokasi dan realisasi. Perubahan langsung memperbarui grafik publik.</p>
    </div>
    <button class="btn-primary" onclick="bukaModalAnggaran('tambah')">+ Tambah anggaran</button>
</div>

<!-- Summary Strip -->
<div class="summary-strip">
    <div class="summary-item">
        <span>Alokasi</span>
        <strong><?= formatRp($total_alokasi) ?></strong>
    </div>
    <div class="summary-item">
        <span>Realisasi</span>
        <strong><?= formatRp($total_realisasi) ?></strong>
    </div>
    <div class="summary-item">
        <span>Sisa Anggaran</span>
        <strong><?= formatRp($sisa) ?></strong>
    </div>
    <div class="summary-item">
        <span>Serapan</span>
        <strong><?= $serapan ?>%</strong>
    </div>
</div>

<!-- Tabel Data Anggaran -->
<div class="card">
    <h3 class="card-title" style="margin-bottom:16px;">Data anggaran 2026</h3>
    <div style="display:grid; grid-template-columns: 1fr 220px; gap:14px; margin-bottom:18px;">
        <input type="text" id="cariBidangInput" class="search-lime" placeholder="Cari nama bidang..." onkeyup="filterAnggaran()">
        <select id="filterBidangSelect" class="select-box" onchange="filterAnggaran()">
            <option value="">Semua Bidang</option>
            <?php foreach ($_SESSION['anggaran'] as $a): ?>
                <option value="<?= strtolower($a['bidang']) ?>"><?= htmlspecialchars($a['bidang']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <table class="data-table" id="tabelAnggaran">
        <thead>
            <tr>
                <th>Bidang</th>
                <th>Alokasi</th>
                <th>Realisasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['anggaran'] as $item): ?>
            <tr data-bidang="<?= strtolower($item['bidang']) ?>">
                <td><strong><?= htmlspecialchars($item['bidang']) ?></strong></td>
                <td style="color:var(--text-muted);"><?= formatJuta($item['alokasi']) ?></td>
                <td><strong><?= formatJuta($item['realisasi']) ?></strong></td>
                <td>
                    <button class="action-link" onclick='bukaModalAnggaran("ubah", <?= json_encode($item) ?>)'>Ubah</button>
                    <button class="action-link danger" onclick='bukaModalAnggaran("hapus", <?= json_encode($item) ?>)'>Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="font-size:12px; color:var(--text-muted); margin-top:14px;">
        <?= count($_SESSION['anggaran']) ?> bidang · Seluruh data telah dipublikasikan
    </p>
</div>

<!-- Callout Transparansi -->
<div class="info-banner" style="flex-direction:column; align-items:flex-start; gap:4px; padding:16px 20px;">
    <strong>Perubahan tercatat, publik tetap mendapat informasi.</strong>
    <span style="color:var(--text-muted);">Tambah, ubah, atau hapus data wajib disertai alasan. Penghapusan memerlukan konfirmasi dan tetap tersimpan dalam riwayat aktivitas.</span>
</div>

<!-- Riwayat Perubahan Anggaran -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat perubahan anggaran</h3>
        <span style="font-size:11.5px; color:var(--text-muted);">Tercatat otomatis · tidak dapat diedit</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu / Staf</th>
                <th>Perubahan</th>
                <th>Alasan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($_SESSION['riwayat'], 0, 4) as $log): ?>
            <tr>
                <td>
                    <div><?= htmlspecialchars($log['waktu_lengkap']) ?></div>
                    <strong><?= htmlspecialchars($log['pengguna']) ?></strong>
                </td>
                <td>
                    <div><?= htmlspecialchars($log['objek']) ?></div>
                    <strong><?= htmlspecialchars($log['sebelum']) ?> → <?= htmlspecialchars($log['sesudah']) ?></strong>
                </td>
                <td style="color:var(--text-muted); max-width:280px;"><?= htmlspecialchars($log['alasan']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal CRUD Anggaran -->
<div id="modalAnggaran" class="modal-backdrop">
    <div class="modal-card" id="modalAnggaranBody"></div>
</div>

<?php include 'layout_footer.php'; ?>