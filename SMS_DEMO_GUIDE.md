# Sidang Management System (SMS) Demo Guide

## Setup Cepat

```bash
composer install
npm install
php artisan migrate:fresh --seed
php artisan storage:link
npm run dev
php artisan serve
```

Jika route/view terasa masih memakai versi lama:

```bash
php artisan optimize:clear
```

## Akun Demo

Semua akun seed memakai password:

```txt
password
```

Daftar lengkap akun ada di `SEED_ACCOUNTS.txt`.

Role yang tersedia:
- Admin: `admin1@sms.com`, `admin2@sms.com`
- Operator: `operator1@sms.com`, `operator2@sms.com`
- Mahasiswa: `mahasiswa1@sms.com`, `mahasiswa2@sms.com`
- Dosen Penguji: `dosen-penguji1@sms.com`, `dosen-penguji2@sms.com`
- Dosen Pembimbing: `dosen-pembimbing1@sms.com`, `dosen-pembimbing2@sms.com`
- Kaprodi: `kaprodi1@sms.com`, `kaprodi2@sms.com`
- Staff: `staff1@sms.com`, `staff2@sms.com`

## Fitur yang Sudah Berjalan

- Login, register mahasiswa, logout.
- Custom RBAC role/permission, termasuk role `operator`.
- Middleware role per area halaman.
- Seeder demo untuk role, permission, prodi, periode sidang, jenis berkas, dosen, mahasiswa, pendaftaran, berkas, jadwal, template revisi, dan notifikasi.
- Schema domain inti SMS, termasuk tabel kompatibilitas SRS seperti `jenis_berkas`, `periode_sidangs`, `notifikasis`, `audit_logs`, `honor_rekaps`.
- Approval/decline berkas dengan notifikasi dan audit log.
- Pendaftaran sidang mahasiswa dari Blade form.
- Upload dan download berkas lewat storage Laravel.
- Penjadwalan dengan validasi konflik dosen.
- Publish/reschedule jadwal dengan history, notifikasi, dan audit.
- Perubahan penguji dengan riwayat dan export CSV.
- Dosen submit nilai komponen dan revisi.
- Admin publish nilai setelah 3 penilai submit.
- Finalisasi sidang dengan validasi nilai/revisi dan pembukaan slot revisi mahasiswa.
- Review revisi mahasiswa approve/reject.
- Rekap honor dasar untuk sidang finalized.
- Topbar menampilkan user login, role, dan notifikasi real.
- Flash success/error dan validation errors global.
- Beberapa halaman mahasiswa utama sudah mulai memakai data backend: dashboard, profil, pendaftaran, jadwal, nilai.

## Placeholder / Lanjutan

- Sebagian halaman admin/dosen/kaprodi/staff masih memakai layout slicing dan data display statis, tetapi route dan backend core sudah tersedia.
- Import XLSX dan DOCX advanced menunggu ekstensi PHP `zip` dan package terkait. Saat ini import CSV dan document fallback basic tersedia.
- Email, WhatsApp, queue, PDF advanced, dan analytics lanjutan belum diaktifkan.
- CRUD master data granular belum dipisah per controller, masih siap dikembangkan di atas schema/service yang ada.

## Manual Test Checklist

### Mahasiswa
1. Login `mahasiswa1@sms.com`.
2. Buka dashboard, profil, jadwal sidang.
3. Submit pendaftaran dari `/mahasiswa/pendaftaran-sidang`.
4. Upload berkas lewat endpoint upload jika form upload sudah dipasang pada halaman berkas.
5. Cek nilai hanya muncul setelah admin publish.

### Admin / Operator
1. Login `admin1@sms.com` atau `operator1@sms.com`.
2. Buka dashboard admin dan halaman pendaftaran berkas.
3. Approve/decline berkas via endpoint admin.
4. Publish/reschedule jadwal.
5. Ganti penguji dan export riwayat.
6. Publish nilai setelah 3 penilai submit.
7. Finalize sidang dan generate honor.

### Dosen
1. Login dosen penguji/pembimbing.
2. Buka jadwal/form nilai.
3. Submit nilai komponen dan revisi.
4. Pastikan rata-rata/grade tidak tampil di sisi dosen.

### Kaprodi / Staff
1. Login role terkait.
2. Buka dashboard dan halaman monitoring.
3. Verifikasi akses role tidak bisa membuka area role lain kecuali admin.

## Verifikasi Otomatis

```bash
php artisan test
npm run build
```
