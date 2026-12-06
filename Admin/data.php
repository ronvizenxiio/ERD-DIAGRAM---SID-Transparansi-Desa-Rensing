<?php
session_start();

// Default user login sesuai desain
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'nama' => 'Roni Samudra',
        'jabatan' => 'Administrator desa',
        'logged_in' => true
    ];
}

// Inisialisasi Data Awal (Sesuai angka pada desain Figma)
if (!isset($_SESSION['anggaran'])) {
    $_SESSION['anggaran'] = [
        ['id' => 1, 'bidang' => 'Pembangunan', 'alokasi' => 960000000, 'realisasi' => 672000000],
        ['id' => 2, 'bidang' => 'Pemerintahan', 'alokasi' => 600000000, 'realisasi' => 390000000],
        ['id' => 3, 'bidang' => 'Pemberdayaan', 'alokasi' => 480000000, 'realisasi' => 288000000],
        ['id' => 4, 'bidang' => 'Pembinaan', 'alokasi' => 360000000, 'realisasi' => 210000000],
    ];
}

if (!isset($_SESSION['program'])) {
    $_SESSION['program'] = [
        ['id' => 1, 'nama' => 'Perbaikan jalan lingkungan', 'lokasi' => 'Dusun Rensing', 'anggaran' => 320000000, 'progres' => 75],
        ['id' => 2, 'nama' => 'Revitalisasi posyandu desa', 'lokasi' => 'Desa Rensing', 'anggaran' => 180000000, 'progres' => 100],
        ['id' => 3, 'nama' => 'Pembangunan saluran irigasi', 'lokasi' => 'Area persawahan', 'anggaran' => 240000000, 'progres' => 50],
        ['id' => 4, 'nama' => 'Pengadaan lampu jalan tenaga surya', 'lokasi' => 'Dusun Rensing Timur', 'anggaran' => 150000000, 'progres' => 0],
    ];
}

if (!isset($_SESSION['laporan'])) {
    $_SESSION['laporan'] = [
        ['id' => 1, 'judul' => 'Laporan realisasi APBDes 2026', 'periode' => 'Semester I', 'tanggal' => '10 Jul 2026', 'ukuran' => '1,8 MB'],
        ['id' => 2, 'judul' => 'Rincian APBDes Rensing 2026', 'periode' => 'Tahun 2026', 'tanggal' => '08 Jan 2026', 'ukuran' => '2,4 MB'],
        ['id' => 3, 'judul' => 'Laporan pembangunan desa', 'periode' => 'Triwulan III', 'tanggal' => '05 Okt 2026', 'ukuran' => '1,2 MB'],
    ];
}

if (!isset($_SESSION['aspirasi'])) {
    $_SESSION['aspirasi'] = [
        [
            'kode' => 'RSG-2026-0042',
            'judul' => 'Perbaikan saluran irigasi',
            'judul_lengkap' => 'Perbaikan saluran irigasi di Dusun Rensing Timur',
            'kategori' => 'Program pembangunan',
            'pengirim' => 'Siti Aminah',
            'kontak' => '0812 3456 7890',
            'waktu' => '12 Nov, 10.42',
            'waktu_lengkap' => '12 November 2026, 10.42 WITA',
            'status' => 'Baru',
            'isi' => "Saluran irigasi di dekat lahan warga sering tersumbat. Mohon peninjauan dan perbaikan agar aliran air ke sawah kembali lancar.\nLokasi berada di dekat jalan utama Dusun Rensing Timur.",
            'tanggapan' => 'Terima kasih atas masukannya. Tim desa akan memeriksa lokasi saluran irigasi dan mengoordinasikan tindak lanjut dengan pelaksana program.'
        ],
        [
            'kode' => 'RSG-2026-0041',
            'judul' => 'Lampu jalan di lingkungan desa',
            'judul_lengkap' => 'Penerangan lampu jalan di lingkungan desa',
            'kategori' => 'Infrastruktur desa',
            'pengirim' => 'Bjorka',
            'kontak' => '0819 8877 6655',
            'waktu' => '12 Nov, 09.52',
            'waktu_lengkap' => '12 November 2026, 09.52 WITA',
            'status' => 'Baru',
            'isi' => 'Beberapa titik jalan utama desa gelap saat malam hari karena lampu jalan mati. Mohon segera diperbaiki demi keamanan warga.',
            'tanggapan' => ''
        ],
        [
            'kode' => 'RSG-2026-0040',
            'judul' => 'Usulan ketahanan pangan pekarangan',
            'judul_lengkap' => 'Usulan program bibit tanaman pekarangan warga',
            'kategori' => 'Pemberdayaan masyarakat',
            'pengirim' => 'Udin Sedunia',
            'kontak' => '0852 1122 3344',
            'waktu' => '11 Nov, 15.20',
            'waktu_lengkap' => '11 November 2026, 15.20 WITA',
            'status' => 'Baru',
            'isi' => 'Mohon dukungan bibit hortikultura untuk kelompok tani pekarangan di Dusun Barat.',
            'tanggapan' => ''
        ],
        [
            'kode' => 'RSG-2026-0039',
            'judul' => 'Akses jalan menuju sawah',
            'judul_lengkap' => 'Pengerasan akses jalan usaha tani menuju sawah',
            'kategori' => 'Program pembangunan',
            'pengirim' => 'Uciha Amak Daeng',
            'kontak' => '0878 5544 3322',
            'waktu' => '10 Nov, 11.15',
            'waktu_lengkap' => '10 November 2026, 11.15 WITA',
            'status' => 'Ditindaklanjuti',
            'isi' => 'Jalan menuju area persawahan licin saat musim hujan sehingga menyulitkan pengangkutan hasil panen.',
            'tanggapan' => 'Sudah masuk dalam daftar survei teknis tim pelaksana minggu ini.'
        ],
        [
            'kode' => 'RSG-2026-0038',
            'judul' => 'Jadwal posyandu balita',
            'judul_lengkap' => 'Penambahan jadwal layanan posyandu balita',
            'kategori' => 'Pembinaan kemasyarakatan',
            'pengirim' => 'Nurhaliza',
            'kontak' => '0813 9900 1122',
            'waktu' => '08 Nov, 09.00',
            'waktu_lengkap' => '08 November 2026, 09.00 WITA',
            'status' => 'Selesai',
            'isi' => 'Mohon informasi jadwal posyandu dipublikasikan lebih awal di papan informasi desa.',
            'tanggapan' => 'Jadwal posyandu sudah dipublikasikan dan ditempel di setiap balai dusun.'
        ]
    ];
}

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [
        [
            'log_id' => 'LOG-2026-0186',
            'waktu' => '12 Nov · 10.30',
            'waktu_lengkap' => '12 November 2026, 10.30 WITA',
            'pengguna' => 'Roni Samudra',
            'jabatan' => 'Administrator desa',
            'tindakan' => 'Ubah anggaran',
            'objek' => 'Realisasi · Pembangunan desa',
            'sebelum' => 'Rp650.000.000',
            'sesudah' => 'Rp672.000.000',
            'alasan' => 'Realisasi pekerjaan jalan tahap II sesuai berita acara verifikasi.',
            'meta' => 'Bidang pembangunan desa · TA 2026 · Selisih +Rp22.000.000 · Alokasi tetap Rp960.000.000'
        ],
        [
            'log_id' => 'LOG-2026-0185',
            'waktu' => '12 Nov · 09.15',
            'waktu_lengkap' => '12 November 2026, 09.15 WITA',
            'pengguna' => 'Sam Natama',
            'jabatan' => 'Kasi Kesejahteraan',
            'tindakan' => 'Ubah progres',
            'objek' => 'Perbaikan jalan lingkungan',
            'sebelum' => '50%',
            'sesudah' => '75%',
            'alasan' => 'Pekerjaan lapisan dasar telah selesai dan diverifikasi lapangan.',
            'meta' => 'Program pembangunan · Dusun Rensing · TA 2026'
        ],
        [
            'log_id' => 'LOG-2026-0184',
            'waktu' => '12 Nov · 08.40',
            'waktu_lengkap' => '12 November 2026, 08.40 WITA',
            'pengguna' => 'Roni Samudra',
            'jabatan' => 'Administrator desa',
            'tindakan' => 'Unggah laporan',
            'objek' => 'Realisasi anggaran · Semester I',
            'sebelum' => 'Belum terbit',
            'sesudah' => 'Publik (PDF, 1,8 MB)',
            'alasan' => 'Publikasi laporan realisasi APBDes Semester I tahun anggaran 2026.',
            'meta' => 'Dokumen publik · TA 2026'
        ]
    ];
}

// Helper: Catat Riwayat Audit Otomatis
function catatRiwayat($tindakan, $objek, $sebelum, $sesudah, $alasan, $meta = 'TA 2026 · Sistem Rensing') {
    $nomor = 187 + count($_SESSION['riwayat']);
    $baru = [
        'log_id' => 'LOG-2026-0' . $nomor,
        'waktu' => date('d M · H.i'),
        'waktu_lengkap' => date('d F Y, H.i') . ' WITA',
        'pengguna' => $_SESSION['user']['nama'] ?? 'Roni Samudra',
        'jabatan' => $_SESSION['user']['jabatan'] ?? 'Administrator desa',
        'tindakan' => $tindakan,
        'objek' => $objek,
        'sebelum' => $sebelum,
        'sesudah' => $sesudah,
        'alasan' => $alasan,
        'meta' => $meta
    ];
    array_unshift($_SESSION['riwayat'], $baru);
}

// Helper Format Rupiah
function formatRp($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}

function formatJuta($angka) {
    if ($angka >= 1000000000) {
        return 'Rp' . number_format($angka / 1000000000, 2, ',', '.') . ' miliar';
    }
    return 'Rp' . number_format($angka / 1000000, 0, ',', '.') . ' jt';
}