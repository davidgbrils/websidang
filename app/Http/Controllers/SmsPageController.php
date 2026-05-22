<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Dosen;
use App\Models\JenisBerkas;
use App\Models\JadwalSidang;
use App\Models\Mahasiswa;
use App\Models\Notifikasi;
use App\Models\PendaftaranSidang;
use App\Models\Prodi;
use App\Models\Sidang;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;

class SmsPageController extends Controller
{
    public function render(string $view, string $role): ViewContract
    {
        abort_unless(View::exists($view), 404);
        $effectiveRole = auth()->user()?->primaryRole() === 'operator' && $role === 'admin' ? 'operator' : $role;

        return view($view, [
            'role' => $effectiveRole,
            'backendStats' => $this->stats(),
            ...$this->roleData($effectiveRole),
        ]);
    }

    private function stats(): array
    {
        return [
            'mahasiswa' => Mahasiswa::count(),
            'dosen' => Dosen::count(),
            'pendaftaran_pending' => PendaftaranSidang::whereIn('status', ['diajukan', 'revisi_berkas'])->count(),
            'sidang_published' => Sidang::whereHas('jadwal', fn ($query) => $query->where('status', 'published'))->count(),
            'notifikasi_unread' => auth()->check() ? Notifikasi::where('user_id', auth()->id())->whereNull('read_at')->count() : 0,
            'audit_logs' => AuditLog::count(),
        ];
    }

    private function roleData(string $role): array
    {
        if (! auth()->check()) {
            return [];
        }

        if ($role === 'mahasiswa') {
            $mahasiswa = auth()->user()->mahasiswa()
                ->with(['prodi', 'pembimbing', 'pendaftaranSidangs.berkas', 'pendaftaranSidangs.sidang.jadwal', 'pendaftaranSidangs.sidang.penilai', 'pendaftaranSidangs.sidang.nilai.dosen', 'pendaftaranSidangs.sidang.nilaiPublish', 'pendaftaranSidangs.sidang.revisiMahasiswaUpload'])
                ->first();
            $pendaftaran = $mahasiswa?->pendaftaranSidangs?->sortByDesc('created_at')->first();
            $sidang = $pendaftaran?->sidang;

            return [
                'mahasiswa' => $mahasiswa,
                'pendaftaran' => $pendaftaran,
                'sidang' => $sidang,
                'jadwal' => $sidang?->jadwal,
                'nilaiPublish' => $sidang?->nilaiPublish,
                'latestNotifications' => Notifikasi::where('user_id', auth()->id())->latest()->limit(5)->get(),
            ];
        }

        if (in_array($role, ['dosen_penguji', 'dosen_pembimbing'], true)) {
            $dosen = auth()->user()->dosen;

            return [
                'dosen' => $dosen,
                'assignedSidangs' => $dosen
                    ? Sidang::whereHas('penilai', fn ($query) => $query->where('dosens.id', $dosen->id)->where('sidang_penguji.is_active', true))->with(['mahasiswa', 'jadwal', 'penilai', 'nilai', 'revisi'])->latest()->get()
                    : collect(),
            ];
        }

        if (in_array($role, ['admin', 'operator'], true)) {
            return [
                'pendaftarans' => PendaftaranSidang::with(['mahasiswa.prodi', 'berkas', 'sidang.jadwal'])->latest()->get(),
                'jadwals' => JadwalSidang::with(['sidang.mahasiswa.prodi', 'sidang.penilai'])->latest()->get(),
                'sidangs' => Sidang::with(['mahasiswa.prodi', 'jadwal', 'penilai', 'nilai.dosen', 'nilaiPublish'])->latest()->get(),
                'dosens' => Dosen::where('is_active', true)->orderBy('nama')->get(),
                'jenisBerkas' => class_exists(JenisBerkas::class) ? JenisBerkas::where('status', 'active')->get() : collect(),
                'prodis' => Prodi::where('is_active', true)->get(),
            ];
        }

        return [];
    }
}
