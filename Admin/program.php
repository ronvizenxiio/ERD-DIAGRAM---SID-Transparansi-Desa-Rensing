<?php
require_once 'data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'update_progres') {
        $id = (int)$_POST['program_id'];
        $progres_baru = (int)$_POST['progres'];
        $alasan = trim($_POST['alasan']);
        foreach ($_SESSION['program'] as &$p) {
            if ($p['id'] === $id) {
                $lama = $p['progres'] . '%';
                $p['progres'] = $progres_baru;
                catatRiwayat('Ubah progres', $p['nama'], $lama, $progres_baru . '%', $alasan);
                break;
            }
        }
    } elseif ($aksi === 'tambah_program') {
        $nama = htmlspecialchars($_POST['nama']);
        $lokasi = htmlspecialchars($_POST['lokasi']);
        $anggaran = (int)$_POST['anggaran'];
        $_SESSION['program'][] = [
            'id' => time(),
            'nama' => $nama,
            'lokasi' => $lokasi,
            'anggaran' => $anggaran,
            'progres' => 0
        ];
        catatRiwayat('Tambah program', $nama, 'Baru', '0% (Rencana)', "Penambahan program pembangunan di $lokasi");
    } elseif ($aksi === 'upload_pdf') {
        $judul = htmlspecialchars($_POST['judul']);
        $periode = htmlspecialchars($_POST['periode']);
        $_SESSION['laporan'][] = [
            'id' => time(),
            'judul' => $judul,
            'periode' => $periode,
            'tanggal' => date('d M Y'),
            'ukuran' => '1,5 MB'
        ];
        catatRiwayat('Unggah laporan', "$judul · $periode", 'Belum terbit', 'Publik (PDF)', "Publikasi dokumen resmi $judul");
    } elseif ($aksi === 'hapus_laporan') {
        $id = (int)$_POST['id'];
        foreach ($_SESSION['laporan'] as $idx => $lap) {
            if ($lap['id'] === $id) {
                catatRiwayat('Hapus laporan', $lap['judul'], 'Publik', 'Dihapus', 'Penghapusan dokumen laporan publik');
                unset($_SESSION['laporan'][$idx]);
                $_SESSION['laporan'] = array_values($_SESSION['laporan']);
                break;
            }
        }
    }
    header('Location: program.php');
    exit;
}

$active_menu = 'program';
$breadcrumb = 'Ruang kerja &nbsp;/&nbsp; Program & Laporan';
include 'layout_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Program & laporan</h1>
        <p class="page-subtitle">Perbarui progres pembangunan dan bagikan dokumen resmi kepada warga.</p>
    </div>
    <button class="btn-primary" onclick="bukaModalTambahProgram()">+ Tambah program</button>
</div>

<!-- Daftar Program Pembangunan -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Program pembangunan</h3>
        <span style="font-size:12px; color:var(--text-muted);"><?= count($_SESSION['program']) ?> program</span>
    </div>

    <div style="display:flex; align-items:center; gap:16px; margin-bottom:18px;">
        <select id="filterStatusProgram" class="select-box" style="width:180px;" onchange="filterProgram()">
            <option value="all">Semua status</option>
            <option value="selesai">Selesai (100%)</option>
            <option value="berjalan">Berjalan (1-99%)</option>
            <option value="rencana">Rencana (0%)</option>
        </select>
        <span style="font-size:12px; color:var(--text-muted);">7 selesai · 4 berjalan · 1 rencana</span>
    </div>

    <table class="data-table" id="tabelProgram">
        <thead>
            <tr>
                <th>Program / Lokasi</th>
                <th>Anggaran</th>
                <th>Progres</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['program'] as $idx => $p): 
                $st = $p['progres'] == 100 ? 'selesai' : ($p['progres'] > 0 ? 'berjalan' : 'rencana');
            ?>
            <tr data-status="<?= $st ?>" style="<?= $idx === 0 ? 'background:#F1F7EE;' : '' ?>">
                <td>
                    <strong><?= htmlspecialchars($p['nama']) ?></strong>
                    <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($p['lokasi']) ?></div>
                </td>
                <td style="color:var(--text-muted);"><?= formatJuta($p['anggaran']) ?></td>
                <td style="width:220px;">
                    <strong style="color:var(--primary-green);"><?= $p['progres'] ?>%</strong>
                    <div class="progress-track" style="margin-top:6px;">
                        <div class="progress-fill" style="width:<?= $p['progres'] ?>%;"></div>
                    </div>
                </td>
                <td style="text-align:right;">
                    <button class="action-link" onclick='pilihProgramUpdate(<?= json_encode($p) ?>)'>Ubah</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Form Perbarui Progres -->
<div class="card" id="formProgresBox">
    <h3 class="card-title">Perbarui progres</h3>
    <p id="labelProgramDipilih" style="color:var(--text-muted); font-size:13px; margin-bottom:18px;">
        <?= htmlspecialchars($_SESSION['program'][0]['nama']) ?>
    </p>

    <form method="POST">
        <input type="hidden" name="aksi" value="update_progres">
        <input type="hidden" name="program_id" id="inputProgramId" value="<?= $_SESSION['program'][0]['id'] ?>">

        <div class="form-group">
            <label>Persentase pembangunan</label>
            <div style="font-size:26px; font-weight:700; margin:8px 0;">
                <span id="nilaiSliderText"><?= $_SESSION['program'][0]['progres'] ?></span> <span style="font-size:14px; color:var(--text-muted);">%</span>
            </div>
            <input type="range" name="progres" id="sliderProgres" min="0" max="100" value="<?= $_SESSION['program'][0]['progres'] ?>" class="green-slider" oninput="updateLabelSlider(this.value)">
            <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-muted); margin-top:4px;">
                <span>0%</span><span>50%</span><span>100%</span>
            </div>
        </div>

        <p id="statusOtomatisText" style="font-size:12.5px; color:var(--primary-green); font-weight:600; margin-bottom:16px;">
            Status otomatis: Berjalan
        </p>

        <div class="form-group">
            <label>Alasan pembaruan</label>
            <input type="text" name="alasan" class="form-control" value="Pekerjaan lapisan dasar telah selesai." required>
        </div>

        <button type="submit" class="btn-primary btn-block">Simpan progres</button>
    </form>
</div>

<!-- Dokumen Laporan Publik -->
<div class="card" id="dokumen">
    <h3 class="card-title">Dokumen laporan publik</h3>
    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:18px;">Laporan yang dipublikasikan dapat langsung diunduh warga.</p>

    <?php foreach ($_SESSION['laporan'] as $lap): ?>
    <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid var(--border-color);">
        <div style="display:flex; align-items:center; gap:14px;">
            <div style="background:var(--lime-soft); color:var(--primary-green); font-weight:700; font-size:11px; padding:10px; border-radius:8px;">PDF</div>
            <div>
                <strong><?= htmlspecialchars($lap['judul']) ?></strong>
                <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($lap['periode']) ?> · <?= htmlspecialchars($lap['tanggal']) ?> · PDF, <?= htmlspecialchars($lap['ukuran']) ?></div>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:16px;">
            <span style="color:var(--primary-green); font-weight:600; font-size:12.5px;">Publik</span>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus dokumen laporan ini?')">
                <input type="hidden" name="aksi" value="hapus_laporan">
                <input type="hidden" name="id" value="<?= $lap['id'] ?>">
                <button type="submit" class="action-link danger">Hapus</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Unggah Laporan PDF -->
<div class="card">
    <h3 class="card-title" style="margin-bottom:16px;">Unggah laporan PDF</h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="upload_pdf">
        <div class="form-group">
            <label>Judul laporan</label>
            <input type="text" name="judul" class="form-control" value="Laporan realisasi APBDes 2026" required>
        </div>
        <div class="form-group">
            <label>Periode laporan</label>
            <input type="text" name="periode" class="form-control" value="Semester II 2026" required>
        </div>
        <div class="form-group">
            <label for="filePdfInput" style="border:1.5px dashed #B5C9BE; background:var(--lime-soft); border-radius:12px; padding:24px; text-align:center; cursor:pointer; display:block;">
                <strong style="color:var(--primary-green);">↑ Pilih atau tarik file PDF ke sini</strong>
                <div id="namaFilePdf" style="font-size:12px; color:var(--text-muted); margin-top:4px;">PDF saja · Maksimal 10 MB</div>
            </label>
            <input type="file" id="filePdfInput" accept=".pdf" style="display:none;" onchange="document.getElementById('namaFilePdf').textContent = 'File dipilih: ' + this.files[0].name">
        </div>
        <button type="submit" class="btn-primary btn-block">Unggah & publikasikan</button>
    </form>
</div>

<!-- Modal Tambah Program -->
<div id="modalProgram" class="modal-backdrop">
    <div class="modal-card">
        <h3 style="margin-bottom:14px;">Tambah Program Desa</h3>
        <form method="POST">
            <input type="hidden" name="aksi" value="tambah_program">
            <div class="form-group">
                <label>Nama Program</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Perbaikan Drainase Dusun">
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" required placeholder="Contoh: Dusun Rensing">
            </div>
            <div class="form-group">
                <label>Pagu Anggaran (Rp)</label>
                <input type="number" name="anggaran" class="form-control" required placeholder="150000000">
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn-outline" onclick="tutupSemuaModal()">Batal</button>
                <button type="submit" class="btn-primary">Simpan Program</button>
            </div>
        </form>
    </div>
</div>

<?php include 'layout_footer.php'; ?>