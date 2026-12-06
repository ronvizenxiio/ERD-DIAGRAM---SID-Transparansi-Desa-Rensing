# SID Transparansi Desa Rensing

Portal transparansi anggaran, program pembangunan, dan aspirasi warga — dibuat dari desain Figma *SID Transparansi*.
Responsif untuk **desktop dan mobile**. **Tanpa dependensi luar**: cukup Python 3.9+ (SQLite sudah bawaan).

## Menjalankan
```bash
cd sid-transparansi
python3 server.py            # buka http://localhost:8000
```
Login staf awal: `roni` / `Rensing#2026` (juga `aini`, `sam`). **Segera ganti:**
```bash
python3 server.py setpass roni "KataSandiBaruAnda"
```
Ulang dari data contoh: hentikan server, hapus `sid.db*` dan isi folder `uploads/`, jalankan lagi.
Opsi: `PORT=8080 python3 server.py`, `DB_PATH=/lokasi/sid.db`, `SECURE_COOKIE=1` (wajib bila memakai HTTPS).

## Halaman
| Publik | Admin (butuh login) |
|---|---|
| `#/` Beranda · `#/anggaran` · `#/program` · `#/program/ID` · `#/laporan` · `#/aspirasi` (+ cek tiket) · `#/aspirasi/terkirim` | `#/login` · `#/admin` Dashboard · `#/admin/anggaran` · `#/admin/program` (program + progres + laporan PDF) · `#/admin/aspirasi` (+ detail) · `#/admin/riwayat` (+ detail sebelum/sesudah) |

## Struktur
```
server.py    API REST + server statis (stdlib)      schema.sql  tabel, indeks, trigger
seed.py      data contoh sesuai desain              web/        index.html, style.css, app.js (SPA)
docs/FLOWCHART.md  flowchart + ERD (Mermaid)        uploads/    PDF laporan (di luar web/)
```

## Aturan bisnis & keamanan
- Tambah/ubah/hapus anggaran wajib **alasan ≥ 10 karakter**; realisasi tidak boleh > alokasi.
- Setiap perubahan dicatat di `activity_logs` (siapa, kapan WITA, sebelum→sesudah, alasan). **Trigger SQLite melarang UPDATE/DELETE** pada log.
- Hapus = *soft delete* (hilang dari publik, jejak tetap ada). Status program otomatis dari progres (0% Rencana, 1–99% Berjalan, 100% Selesai).
- Sandi di-hash PBKDF2-SHA256 (200 rb iterasi); sesi cookie `HttpOnly` + `SameSite=Strict`; token sesi disimpan ter-hash; batas 5 gagal login/5 menit.
- Semua query terparameter (anti SQL injection); semua teks di-escape di tampilan (anti XSS); CSP ketat tanpa skrip inline.
- PDF: hanya `%PDF-`, maks 10 MB, disimpan dengan nama acak. Aspirasi: honeypot anti-bot + maks 5 kiriman/jam/IP; kontak & isi tidak tampil di publik.

## Catatan
- Desain memuat angka program jalan lingkungan Rp320 jt (daftar) dan Rp540 jt (halaman detail); kode memakai satu sumber data (Rp320 jt). Ubah lewat *Program & laporan → Ubah*.
- Untuk produksi: jalankan di balik HTTPS (Nginx/Caddy), cadangkan `sid.db` dan `uploads/` secara rutin.
