<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\JadwalSidang;
use App\Models\PendaftaranBerkas;
use App\Models\PendaftaranSidang;
use App\Models\Sidang;
use App\Services\DocumentService;
use App\Services\ExaminerChangeService;
use App\Services\FileApprovalService;
use App\Services\HonorService;
use App\Services\ImportService;
use App\Services\RevisionService;
use App\Services\SchedulingService;
use App\Services\ScoringService;
use App\Services\SidangLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminWorkflowController extends Controller
{
    public function validatePendaftaran(PendaftaranSidang $pendaftaran): RedirectResponse
    {
        $pendingOrRejected = $pendaftaran->berkas()
            ->whereIn('status', ['pending', 'rejected'])
            ->exists();

        if ($pendingOrRejected || $pendaftaran->berkas()->count() === 0) {
            return back()->withErrors(['pendaftaran' => 'Semua berkas wajib approved sebelum pendaftaran divalidasi.']);
        }

        $pendaftaran->update([
            'status' => 'tervalidasi',
            'validated_by' => auth()->id(),
            'validated_at' => now(),
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        app(\App\Services\AuditLogService::class)->record('pendaftaran.validate', $pendaftaran, [], $pendaftaran->fresh()->toArray());

        return back()->with('status', 'Pendaftaran berhasil divalidasi.');
    }

    public function createJadwal(Request $request, PendaftaranSidang $pendaftaran, SchedulingService $service): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
            'ruang' => ['nullable', 'string', 'max:100'],
            'link_meeting' => ['nullable', 'url'],
            'penguji_1_id' => ['required', 'exists:dosens,id'],
            'penguji_2_id' => ['required', 'exists:dosens,id', 'different:penguji_1_id'],
            'pembimbing_id' => ['required', 'exists:dosens,id', 'different:penguji_1_id', 'different:penguji_2_id'],
        ]);

        $service->createFromPendaftaran(
            $pendaftaran,
            [
                'tanggal' => $data['tanggal'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'] ?? null,
                'ruang' => $data['ruang'] ?? null,
                'link_meeting' => $data['link_meeting'] ?? null,
                'periode' => $pendaftaran->periode,
                'jenis_sidang' => $pendaftaran->jenis_sidang,
            ],
            [
                ['dosen_id' => $data['penguji_1_id'], 'role' => 'penguji_1', 'honor_rate' => 250000],
                ['dosen_id' => $data['penguji_2_id'], 'role' => 'penguji_2', 'honor_rate' => 250000],
                ['dosen_id' => $data['pembimbing_id'], 'role' => 'pembimbing', 'honor_rate' => 200000],
            ],
            auth()->id()
        );

        return back()->with('status', 'Jadwal draft berhasil dibuat.');
    }

    public function approveBerkas(PendaftaranBerkas $berkas, FileApprovalService $service): RedirectResponse
    {
        $service->approve($berkas, auth()->id());

        return back()->with('status', 'Berkas disetujui.');
    }

    public function declineBerkas(Request $request, PendaftaranBerkas $berkas, FileApprovalService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:1000']]);
        $service->decline($berkas, auth()->id(), $data['catatan_admin']);

        return back()->with('status', 'Berkas ditolak dan notifikasi revisi dikirim.');
    }

    public function publishJadwal(JadwalSidang $jadwal, SchedulingService $service): RedirectResponse
    {
        $service->publish($jadwal, auth()->id());

        return back()->with('status', 'Jadwal sidang dipublish.');
    }

    public function reschedule(Request $request, JadwalSidang $jadwal, SchedulingService $service): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
            'ruang' => ['nullable', 'string', 'max:100'],
            'link_meeting' => ['nullable', 'url'],
            'alasan' => ['required', 'string', 'max:1000'],
        ]);

        $alasan = $data['alasan'];
        unset($data['alasan']);
        $service->reschedule($jadwal, $data, $alasan, auth()->id());

        return back()->with('status', 'Jadwal berhasil diubah.');
    }

    public function changeExaminer(Request $request, Sidang $sidang, ExaminerChangeService $service): RedirectResponse
    {
        $data = $request->validate([
            'dosen_lama_id' => ['required', 'exists:dosens,id'],
            'dosen_pengganti_id' => ['required', 'exists:dosens,id', 'different:dosen_lama_id'],
            'role' => ['required', 'in:penguji,pembimbing'],
            'alasan' => ['required', 'string', 'max:1000'],
        ]);

        $service->apply(
            $sidang,
            Dosen::findOrFail($data['dosen_lama_id']),
            Dosen::findOrFail($data['dosen_pengganti_id']),
            $data['role'],
            $data['alasan'],
            auth()->id()
        );

        return back()->with('status', 'Penguji berhasil diganti.');
    }

    public function publishNilai(Request $request, Sidang $sidang, ScoringService $service): RedirectResponse
    {
        $data = $request->validate(['publish_at' => ['nullable', 'date']]);
        $service->publish($sidang, auth()->id(), $data['publish_at'] ?? null);

        return back()->with('status', 'Nilai berhasil dipublish.');
    }

    public function updateSidangStatus(Request $request, Sidang $sidang, SidangLifecycleService $service): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:scheduled,ongoing,clear,finalized'],
            'override' => ['nullable', 'boolean'],
        ]);

        $service->setStatus($sidang, $data['status'], auth()->id(), $request->boolean('override'));

        return back()->with('status', 'Status sidang berhasil diperbarui.');
    }

    public function approveRevisi(Request $request, int $uploadId, RevisionService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:1000']]);
        $service->approveUpload($uploadId, auth()->id(), $data['catatan_admin'] ?? null);

        return back()->with('status', 'Revisi mahasiswa disetujui.');
    }

    public function rejectRevisi(Request $request, int $uploadId, RevisionService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:1000']]);
        $service->rejectUpload($uploadId, auth()->id(), $data['catatan_admin']);

        return back()->with('status', 'Revisi mahasiswa ditolak.');
    }

    public function generateHonor(Request $request, HonorService $service): RedirectResponse
    {
        $data = $request->validate(['periode' => ['required', 'string', 'max:50']]);
        $rows = $service->generateForPeriod($data['periode'], auth()->id());

        return back()->with('status', "Rekap honor periode {$data['periode']} dibuat untuk {$rows} dosen.");
    }

    public function generateDocument(Sidang $sidang, DocumentService $service)
    {
        $path = $service->generateTextDoc($sidang, 'ringkasan-sidang', [
            'Sidang Skripsi',
            'Mahasiswa: '.$sidang->mahasiswa->nama,
            'Judul: '.$sidang->mahasiswa->judul_skripsi,
            'Status: '.$sidang->status,
        ], auth()->id());

        return Storage::disk('local')->download($path);
    }

    public function previewImport(Request $request, ImportService $service): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls'],
            'mapping' => ['required', 'array'],
        ]);

        $result = $service->previewJadwal($data['file'], $data['mapping'], auth()->id());

        return back()->with('import_preview', $result);
    }

    public function exportExaminerChanges(): StreamedResponse
    {
        $rows = \DB::table('examiner_changes')
            ->join('sidangs', 'sidangs.id', '=', 'examiner_changes.sidang_id')
            ->join('dosens as lama', 'lama.id', '=', 'examiner_changes.dosen_lama_id')
            ->join('dosens as pengganti', 'pengganti.id', '=', 'examiner_changes.dosen_pengganti_id')
            ->select('sidangs.id as sidang_id', 'lama.nama as dosen_lama', 'pengganti.nama as dosen_pengganti', 'examiner_changes.role', 'examiner_changes.alasan', 'examiner_changes.applied_at')
            ->orderByDesc('examiner_changes.applied_at')
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['sidang_id', 'dosen_lama', 'dosen_pengganti', 'role', 'alasan', 'applied_at']);
            foreach ($rows as $row) {
                fputcsv($out, (array) $row);
            }
            fclose($out);
        }, 'riwayat-perubahan-penguji.csv', ['Content-Type' => 'text/csv']);
    }
}
