// Toggle Lihat/Sembunyikan Password di Halaman Login
function togglePassword() {
    const input = document.getElementById('loginPass');
    const btn = document.getElementById('btnTogglePass');
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Sembunyikan';
    } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
    }
}

// Filter Pencarian & Dropdown pada Tabel Anggaran
function filterAnggaran() {
    const keyword = document.getElementById('cariBidangInput').value.toLowerCase();
    const bidang = document.getElementById('filterBidangSelect').value.toLowerCase();
    const rows = document.querySelectorAll('#tabelAnggaran tbody tr');

    rows.forEach(row => {
        const nama = row.getAttribute('data-bidang');
        const cocokKata = nama.includes(keyword);
        const cocokSelect = bidang === '' || nama === bidang;
        row.style.display = (cocokKata && cocokSelect) ? '' : 'none';
    });
}

// Modal Tambah / Ubah / Hapus Anggaran dengan Alasan Wajib
function bukaModalAnggaran(mode, item = null) {
    const modal = document.getElementById('modalAnggaran');
    const body = document.getElementById('modalAnggaranBody');

    if (mode === 'tambah') {
        body.innerHTML = `
            <h3 style="margin-bottom:14px;">Tambah Anggaran Bidang</h3>
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <div class="form-group">
                    <label>Nama Bidang</label>
                    <input type="text" name="bidang" class="form-control" required placeholder="Contoh: Penanggulangan Bencana">
                </div>
                <div class="form-group">
                    <label>Pagu Alokasi (Rp)</label>
                    <input type="number" name="alokasi" class="form-control" required placeholder="150000000">
                </div>
                <div class="form-group">
                    <label>Realisasi Awal (Rp)</label>
                    <input type="number" name="realisasi" class="form-control" value="0" required>
                </div>
                <div class="form-group">
                    <label>Alasan Penambahan (Wajib tercatat di audit)</label>
                    <textarea name="alasan" rows="2" class="form-control" required placeholder="Sesuai APBDes Perubahan TA 2026..."></textarea>
                </div>
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" class="btn-outline" onclick="tutupSemuaModal()">Batal</button>
                    <button type="submit" class="btn-primary">Simpan & Publikasikan</button>
                </div>
            </form>
        `;
    } else if (mode === 'ubah') {
        body.innerHTML = `
            <h3 style="margin-bottom:14px;">Ubah Anggaran — ${item.bidang}</h3>
            <form method="POST">
                <input type="hidden" name="aksi" value="ubah">
                <input type="hidden" name="id" value="${item.id}">
                <div class="form-group">
                    <label>Pagu Alokasi (Rp)</label>
                    <input type="number" name="alokasi" class="form-control" value="${item.alokasi}" required>
                </div>
                <div class="form-group">
                    <label>Realisasi Terbaru (Rp)</label>
                    <input type="number" name="realisasi" class="form-control" value="${item.realisasi}" required>
                </div>
                <div class="form-group">
                    <label>Alasan Perubahan (Wajib untuk jejak audit)</label>
                    <textarea name="alasan" rows="2" class="form-control" required placeholder="Contoh: Verifikasi SPJ tahap II selesai..."></textarea>
                </div>
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" class="btn-outline" onclick="tutupSemuaModal()">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        `;
    } else if (mode === 'hapus') {
        body.innerHTML = `
            <h3 style="margin-bottom:8px; color:#C53030;">Konfirmasi Hapus Bidang</h3>
            <p style="font-size:13px; color:#62706B; margin-bottom:14px;">Anda akan menghapus bidang <strong>${item.bidang}</strong>. Tindakan ini akan dicatat permanen dalam riwayat aktivitas.</p>
            <form method="POST">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="${item.id}">
                <div class="form-group">
                    <label>Alasan Penghapusan (Wajib)</label>
                    <textarea name="alasan" rows="2" class="form-control" required placeholder="Tuliskan alasan penghapusan data..."></textarea>
                </div>
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" class="btn-outline" onclick="tutupSemuaModal()">Batal</button>
                    <button type="submit" class="btn-primary" style="background:#C53030;">Hapus & Catat Audit</button>
                </div>
            </form>
        `;
    }

    modal.style.display = 'flex';
}

// Halaman Program: Pilih baris program untuk diupdate pada form slider
function pilihProgramUpdate(program) {
    document.getElementById('inputProgramId').value = program.id;
    document.getElementById('labelProgramDipilih').textContent = program.nama;
    document.getElementById('sliderProgres').value = program.progres;
    updateLabelSlider(program.progres);
    document.getElementById('formProgresBox').scrollIntoView({ behavior: 'smooth' });
}

function updateLabelSlider(val) {
    document.getElementById('nilaiSliderText').textContent = val;
    const statusText = document.getElementById('statusOtomatisText');
    if (parseInt(val) === 100) {
        statusText.textContent = 'Status otomatis: Selesai';
    } else if (parseInt(val) > 0) {
        statusText.textContent = 'Status otomatis: Berjalan';
    } else {
        statusText.textContent = 'Status otomatis: Rencana';
    }
}

function filterProgram() {
    const status = document.getElementById('filterStatusProgram').value;
    const rows = document.querySelectorAll('#tabelProgram tbody tr');
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        row.style.display = (status === 'all' || rowStatus === status) ? '' : 'none';
    });
}

function bukaModalTambahProgram() {
    document.getElementById('modalProgram').style.display = 'flex';
}

function tutupSemuaModal() {
    document.querySelectorAll('.modal-backdrop').forEach(m => m.style.display = 'none');
}

window.onclick = function(e) {
    if (e.target.classList.contains('modal-backdrop')) {
        tutupSemuaModal();
    }
};