<?php

use App\Http\Controllers\AdminWorkflowController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenWorkflowController;
use App\Http\Controllers\MahasiswaWorkflowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SmsPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect('/login');
    }

    return redirect(match (auth()->user()->primaryRole()) {
        'admin' => '/admin/dashboard',
        'operator' => '/admin/dashboard',
        'dosen_penguji' => '/dosen-penguji/dashboard',
        'dosen_pembimbing' => '/dosen-pembimbing/dashboard',
        'kaprodi' => '/kaprodi/dashboard',
        'staff' => '/staff/dashboard',
        default => '/mahasiswa/dashboard',
    });
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register-mahasiswa', [AuthController::class, 'showRegisterMahasiswa'])->name('register-mahasiswa');
Route::post('/register-mahasiswa', [AuthController::class, 'registerMahasiswa'])->name('register-mahasiswa.store');
Route::get('/forgot-password', fn () => view('auth.forgot-password'))->name('password.request');
Route::get('/reset-password', fn () => view('auth.reset-password'))->name('password.reset');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::post('/notifications/read-all', function () {
    \App\Models\Notifikasi::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);

    return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
})->middleware('auth')->name('notifications.read-all');
Route::post('/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');
Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->middleware('auth')->name('profile.password.update');

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('mahasiswa.dashboard', 'mahasiswa'))->name('dashboard');
    Route::get('/pendaftaran-sidang', fn (SmsPageController $page) => $page->render('mahasiswa.pendaftaran-sidang', 'mahasiswa'))->name('pendaftaran-sidang');
    Route::get('/berkas-persyaratan', fn (SmsPageController $page) => $page->render('mahasiswa.berkas-persyaratan', 'mahasiswa'))->name('berkas-persyaratan');
    Route::get('/jadwal-sidang', fn (SmsPageController $page) => $page->render('mahasiswa.jadwal-sidang', 'mahasiswa'))->name('jadwal-sidang');
    Route::get('/nilai-sidang', fn (SmsPageController $page) => $page->render('mahasiswa.nilai-sidang', 'mahasiswa'))->name('nilai-sidang');
    Route::get('/revisi-sidang', fn (SmsPageController $page) => $page->render('mahasiswa.revisi-sidang', 'mahasiswa'))->name('revisi-sidang');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('mahasiswa.notifikasi', 'mahasiswa'))->name('notifikasi');
    Route::get('/profil', fn (SmsPageController $page) => $page->render('mahasiswa.profil', 'mahasiswa'))->name('profil');
    Route::post('/pendaftaran-sidang', [MahasiswaWorkflowController::class, 'submitPendaftaran'])->name('pendaftaran-sidang.submit');
    Route::post('/pendaftaran/{pendaftaran}/berkas', [MahasiswaWorkflowController::class, 'uploadBerkas'])->name('berkas.upload');
    Route::post('/sidang/{sidang}/revisi/upload', [MahasiswaWorkflowController::class, 'uploadRevisi'])->name('revisi.upload');
    Route::get('/berkas/{berkas}/download', [MahasiswaWorkflowController::class, 'downloadBerkas'])->name('berkas.download');
});

Route::middleware(['auth', 'role:admin,operator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('admin.dashboard', 'admin'))->name('dashboard');
    Route::get('/master-data', fn (SmsPageController $page) => $page->render('admin.master-data', 'admin'))->name('master-data');
    Route::get('/pendaftaran-berkas', fn (SmsPageController $page) => $page->render('admin.pendaftaran-berkas', 'admin'))->name('pendaftaran-berkas');
    Route::get('/chat-berkas', fn (SmsPageController $page) => $page->render('admin.chat-berkas', 'admin'))->name('chat-berkas');
    Route::get('/penjadwalan-sidang', fn (SmsPageController $page) => $page->render('admin.penjadwalan-sidang', 'admin'))->name('penjadwalan-sidang');
    Route::get('/import-excel-jadwal', fn (SmsPageController $page) => $page->render('admin.import-excel-jadwal', 'admin'))->name('import-excel-jadwal');
    Route::get('/perubahan-jadwal', fn (SmsPageController $page) => $page->render('admin.penjadwalan-sidang', 'admin'))->name('perubahan-jadwal');
    Route::get('/perubahan-penguji', fn (SmsPageController $page) => $page->render('admin.penjadwalan-sidang', 'admin'))->name('perubahan-penguji');
    Route::get('/sidang-berlangsung', fn (SmsPageController $page) => $page->render('admin.sidang-berlangsung', 'admin'))->name('sidang-berlangsung');
    Route::get('/penilaian-publish-nilai', fn (SmsPageController $page) => $page->render('admin.penilaian-publish-nilai', 'admin'))->name('penilaian-publish-nilai');
    Route::get('/revisi-sidang', fn (SmsPageController $page) => $page->render('admin.revisi-sidang', 'admin'))->name('revisi-sidang');
    Route::get('/rekap-honor', fn (SmsPageController $page) => $page->render('admin.rekap-honor', 'admin'))->name('rekap-honor');
    Route::get('/laporan', fn (SmsPageController $page) => $page->render('admin.laporan', 'admin'))->name('laporan');
    Route::get('/dokumen-template', fn (SmsPageController $page) => $page->render('admin.dokumen-template', 'admin'))->name('dokumen-template');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('admin.notifikasi', 'admin'))->name('notifikasi');
    Route::get('/audit-log', fn (SmsPageController $page) => $page->render('admin.laporan', 'admin'))->name('audit-log');
    Route::get('/pengaturan', fn (SmsPageController $page) => $page->render('admin.pengaturan', 'admin'))->name('pengaturan');
    Route::post('/berkas/{berkas}/approve', [AdminWorkflowController::class, 'approveBerkas'])->name('berkas.approve');
    Route::post('/berkas/{berkas}/decline', [AdminWorkflowController::class, 'declineBerkas'])->name('berkas.decline');
    Route::post('/pendaftaran/{pendaftaran}/validate', [AdminWorkflowController::class, 'validatePendaftaran'])->name('pendaftaran.validate');
    Route::post('/pendaftaran/{pendaftaran}/jadwal', [AdminWorkflowController::class, 'createJadwal'])->name('pendaftaran.jadwal.create');
    Route::post('/jadwal/{jadwal}/publish', [AdminWorkflowController::class, 'publishJadwal'])->name('jadwal.publish');
    Route::put('/jadwal/{jadwal}/reschedule', [AdminWorkflowController::class, 'reschedule'])->name('jadwal.reschedule');
    Route::post('/sidang/{sidang}/examiner-change', [AdminWorkflowController::class, 'changeExaminer'])->name('sidang.examiner-change');
    Route::post('/sidang/{sidang}/status', [AdminWorkflowController::class, 'updateSidangStatus'])->name('sidang.status');
    Route::get('/examiner-changes/export', [AdminWorkflowController::class, 'exportExaminerChanges'])->name('examiner-changes.export');
    Route::post('/sidang/{sidang}/nilai/publish', [AdminWorkflowController::class, 'publishNilai'])->name('sidang.nilai.publish');
    Route::post('/revisi-upload/{uploadId}/approve', [AdminWorkflowController::class, 'approveRevisi'])->name('revisi.approve');
    Route::post('/revisi-upload/{uploadId}/reject', [AdminWorkflowController::class, 'rejectRevisi'])->name('revisi.reject');
    Route::post('/honor/generate', [AdminWorkflowController::class, 'generateHonor'])->name('honor.generate');
    Route::post('/sidang/{sidang}/documents/generate', [AdminWorkflowController::class, 'generateDocument'])->name('sidang.documents.generate');
    Route::post('/import-excel-jadwal/preview', [AdminWorkflowController::class, 'previewImport'])->name('import-excel-jadwal.preview');
});

Route::middleware(['auth', 'role:dosen_penguji'])->prefix('dosen-penguji')->name('dosen-penguji.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('dosen-penguji.dashboard', 'dosen_penguji'))->name('dashboard');
    Route::get('/jadwal-menguji', fn (SmsPageController $page) => $page->render('dosen-penguji.jadwal-menguji', 'dosen_penguji'))->name('jadwal-menguji');
    Route::get('/jadwal-sidang', fn (SmsPageController $page) => $page->render('dosen-penguji.jadwal-menguji', 'dosen_penguji'))->name('jadwal-sidang');
    Route::get('/mahasiswa-diuji', fn (SmsPageController $page) => $page->render('dosen-penguji.dashboard', 'dosen_penguji'))->name('mahasiswa-diuji');
    Route::get('/formulir-sidang', fn (SmsPageController $page) => $page->render('dosen-penguji.penilaian-sidang', 'dosen_penguji'))->name('formulir-sidang');
    Route::get('/penilaian-sidang', fn (SmsPageController $page) => $page->render('dosen-penguji.penilaian-sidang', 'dosen_penguji'))->name('penilaian-sidang');
    Route::get('/revisi-mahasiswa', fn (SmsPageController $page) => $page->render('dosen-penguji.revisi-mahasiswa', 'dosen_penguji'))->name('revisi-mahasiswa');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('dosen-penguji.notifikasi', 'dosen_penguji'))->name('notifikasi');
    Route::get('/profil', fn (SmsPageController $page) => $page->render('dosen-penguji.dashboard', 'dosen_penguji'))->name('profil');
    Route::post('/sidang/{sidang}/nilai', [DosenWorkflowController::class, 'submitNilai'])->name('sidang.nilai.submit');
    Route::post('/sidang/{sidang}/revisi', [DosenWorkflowController::class, 'submitRevisi'])->name('sidang.revisi.submit');
});

Route::middleware(['auth', 'role:dosen_pembimbing'])->prefix('dosen-pembimbing')->name('dosen-pembimbing.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('dosen-pembimbing.dashboard', 'dosen_pembimbing'))->name('dashboard');
    Route::get('/bimbingan-mahasiswa', fn (SmsPageController $page) => $page->render('dosen-pembimbing.bimbingan-mahasiswa', 'dosen_pembimbing'))->name('bimbingan-mahasiswa');
    Route::get('/mahasiswa-bimbingan', fn (SmsPageController $page) => $page->render('dosen-pembimbing.bimbingan-mahasiswa', 'dosen_pembimbing'))->name('mahasiswa-bimbingan');
    Route::get('/persetujuan-sidang', fn (SmsPageController $page) => $page->render('dosen-pembimbing.persetujuan-sidang', 'dosen_pembimbing'))->name('persetujuan-sidang');
    Route::get('/jadwal-sidang', fn (SmsPageController $page) => $page->render('dosen-pembimbing.jadwal-sidang', 'dosen_pembimbing'))->name('jadwal-sidang');
    Route::get('/jadwal-sidang-bimbingan', fn (SmsPageController $page) => $page->render('dosen-pembimbing.jadwal-sidang', 'dosen_pembimbing'))->name('jadwal-sidang-bimbingan');
    Route::get('/penilaian-sidang', fn (SmsPageController $page) => $page->render('dosen-pembimbing.penilaian-sidang', 'dosen_pembimbing'))->name('penilaian-sidang');
    Route::get('/form-nilai', fn (SmsPageController $page) => $page->render('dosen-pembimbing.penilaian-sidang', 'dosen_pembimbing'))->name('form-nilai');
    Route::get('/form-revisi', fn (SmsPageController $page) => $page->render('dosen-pembimbing.penilaian-sidang', 'dosen_pembimbing'))->name('form-revisi');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('dosen-pembimbing.notifikasi', 'dosen_pembimbing'))->name('notifikasi');
    Route::get('/profil', fn (SmsPageController $page) => $page->render('dosen-pembimbing.dashboard', 'dosen_pembimbing'))->name('profil');
    Route::post('/sidang/{sidang}/nilai', [DosenWorkflowController::class, 'submitNilai'])->name('sidang.nilai.submit');
    Route::post('/sidang/{sidang}/revisi', [DosenWorkflowController::class, 'submitRevisi'])->name('sidang.revisi.submit');
});

Route::middleware(['auth', 'role:kaprodi'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('kaprodi.dashboard', 'kaprodi'))->name('dashboard');
    Route::get('/kuota-bimbingan', fn (SmsPageController $page) => $page->render('kaprodi.kinerja-dosen', 'kaprodi'))->name('kuota-bimbingan');
    Route::get('/monitoring-beban-dosen', fn (SmsPageController $page) => $page->render('kaprodi.kinerja-dosen', 'kaprodi'))->name('monitoring-beban-dosen');
    Route::get('/monitoring-sidang', fn (SmsPageController $page) => $page->render('kaprodi.monitoring-sidang', 'kaprodi'))->name('monitoring-sidang');
    Route::get('/jadwal-sidang', fn (SmsPageController $page) => $page->render('kaprodi.monitoring-sidang', 'kaprodi'))->name('jadwal-sidang');
    Route::get('/rekap-sidang', fn (SmsPageController $page) => $page->render('kaprodi.laporan-kelulusan', 'kaprodi'))->name('rekap-sidang');
    Route::get('/laporan-kelulusan', fn (SmsPageController $page) => $page->render('kaprodi.laporan-kelulusan', 'kaprodi'))->name('laporan-kelulusan');
    Route::get('/laporan', fn (SmsPageController $page) => $page->render('kaprodi.laporan-kelulusan', 'kaprodi'))->name('laporan');
    Route::get('/kinerja-dosen', fn (SmsPageController $page) => $page->render('kaprodi.kinerja-dosen', 'kaprodi'))->name('kinerja-dosen');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('kaprodi.notifikasi', 'kaprodi'))->name('notifikasi');
    Route::get('/profil', fn (SmsPageController $page) => $page->render('kaprodi.dashboard', 'kaprodi'))->name('profil');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', fn (SmsPageController $page) => $page->render('staff.dashboard', 'staff'))->name('dashboard');
    Route::get('/persiapan-ruangan', fn (SmsPageController $page) => $page->render('staff.persiapan-ruangan', 'staff'))->name('persiapan-ruangan');
    Route::get('/jadwal-sidang-hari-ini', fn (SmsPageController $page) => $page->render('staff.persiapan-ruangan', 'staff'))->name('jadwal-sidang-hari-ini');
    Route::get('/presensi-sidang', fn (SmsPageController $page) => $page->render('staff.persiapan-ruangan', 'staff'))->name('presensi-sidang');
    Route::get('/dokumen-pendukung', fn (SmsPageController $page) => $page->render('staff.persiapan-ruangan', 'staff'))->name('dokumen-pendukung');
    Route::get('/notifikasi', fn (SmsPageController $page) => $page->render('staff.notifikasi', 'staff'))->name('notifikasi');
    Route::get('/profil', fn (SmsPageController $page) => $page->render('staff.dashboard', 'staff'))->name('profil');
});
