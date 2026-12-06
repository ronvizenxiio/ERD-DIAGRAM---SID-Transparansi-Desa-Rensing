<?php
require_once 'data.php';

$filter_status = $_GET['status'] ?? 'Semua';
$semua = $_SESSION['aspirasi'];

$count_semua = count($semua);
$count_baru = count(array_filter($semua, fn($a) => $a['status'] === 'Baru'));
$count_proses = count(array_filter($semua, fn($a) => $a['status'] === 'Ditindaklanjuti'));
$count_selesai = count(array_filter($semua, fn($a) => $a['status'] === 'Selesai'));

$filtered = $filter_status === 'Semua'
    ? $semua
    : array_values(array_filter($semua, fn($a) => $a['status'] === $filter_status));

$active_menu = 'aspirasi';
$breadcrumb = 'Ruang kerja &nbsp;/&nbsp; Aspirasi warga';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Aspirasi warga</h1>
        <p class="page-subtitle">Dengarkan masukan, tindak lanjuti, dan jaga kepercayaan warga.</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filter-pills">
    <a href="?status=Semua" class="pill <?= $filter_status === 'Semua' ? 'active-dark' : '' ?>">Semua &nbsp;<?= $count_semua ?></a>
    <a href="?status=Baru" class="pill <?= $filter_status === 'Baru' ? 'active-lime' : '' ?>">Baru &nbsp;<?= $count_baru ?></a>
    <a href="?status=Ditindaklanjuti" class="pill <?= $filter_status === 'Ditindaklanjuti' ? 'active-dark' : '' ?>">Ditindaklanjuti &nbsp;<?= $count_proses ?></a>
    <a href="?status=Selesai" class="pill <?= $filter_status === 'Selesai' ? 'active-dark' : '' ?>">Selesai &nbsp;<?= $count_selesai ?></a>
</div>

<div class="card">
    <h3 class="card-title" style="margin-bottom:18px;">Kotak masuk</h3>

    <?php foreach ($filtered as $item): 
        $is_baru = $item['status'] === 'Baru';
        $badge_cls = $is_baru ? 'badge-baru' : ($item['status'] === 'Selesai' ? 'badge-selesai' : 'badge-proses');
    ?>
    <a href="detail_aspirasi.php?kode=<?= urlencode($item['kode']) ?>" class="aspirasi-item <?= $is_baru ? 'status-baru' : '' ?>">
        <div class="kode-tag"><?= htmlspecialchars($item['kode']) ?></div>
        <div style="font-size:15.5px; font-weight:700; margin:4px 0;"><?= htmlspecialchars($item['judul']) ?></div>
        <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($item['pengirim']) ?> · <?= htmlspecialchars($item['waktu']) ?></div>
        <span class="badge-status <?= $badge_cls ?>"><?= htmlspecialchars($item['status']) ?></span>
    </a>
    <?php endforeach; ?>

    <p style="font-size:12px; color:var(--text-muted); margin:18px 0 12px;">
        Menampilkan <?= count($filtered) ?> dari <?= $count_semua ?> aspirasi
    </p>
    <a href="index.php" class="btn-outline btn-block" style="justify-content:center;">← Sebelumnya</a>
</div>

<?php include 'layout_footer.php'; ?>