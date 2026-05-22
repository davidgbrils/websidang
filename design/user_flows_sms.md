# User Flow Diagrams - Sidang Management System

## 1. Mahasiswa Flow
[Login] -> [Dashboard] -> [Pendaftaran Sidang] -> (Input Data & Upload Berkas) -> [Status: Menunggu Verifikasi] -> [Jadwal Terbit] -> [Sidang Selesai] -> [Lihat Nilai] -> [Upload Revisi] -> [Finalized]

## 2. Admin Scheduling Flow
[Login] -> [Inbox Registrasi] -> (Verifikasi Berkas) -> [Penjadwalan Sidang] -> (Pilih Mahasiswa, Ruang, Penguji) -> (Cek Konflik) -> [Publish Jadwal] -> [Notifikasi ke User]

## 3. Dosen Penguji Assessment Flow
[Login] -> [Jadwal Hari Ini] -> [Formulir Sidang] -> (Input Presensi) -> (Input Nilai Komponen) -> (Input Catatan Revisi) -> [Submit Assessment] -> [Status: Submitted]

## 4. Kaprodi Monitoring Flow
[Login] -> [Dashboard Monitoring] -> [Cek Beban Dosen] -> [Kuota Bimbingan] -> (Update Kuota jika Overload) -> [Lihat Rekap Laporan] -> [Download PDF]
