<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranBerkas;
use App\Models\PendaftaranSidang;
use App\Models\Sidang;
use App\Services\RevisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaWorkflowController extends Controller
{
    public function submitPendaftaran(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul_skripsi' => ['required', 'string', 'max:255'],
            'abstrak' => ['nullable', 'string'],
            'preferensi_jadwal' => ['nullable', 'string', 'max:100'],
        ]);

        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();

        PendaftaranSidang::updateOrCreate(
            ['mahasiswa_id' => $mahasiswa->id],
            array_merge($data, [
                'prodi_id' => $mahasiswa->prodi_id,
                'pembimbing_id' => $mahasiswa->pembimbing_id,
                'jenis_sidang' => $data['jenis_sidang'] ?? 'skripsi',
                'periode' => $data['periode'] ?? now()->format('Y'),
                'status' => 'diajukan',
                'submitted_at' => now(),
            ])
        );

        return back()->with('status', 'Pendaftaran sidang berhasil diajukan.');
    }

    public function uploadBerkas(Request $request, PendaftaranSidang $pendaftaran): RedirectResponse
    {
        abort_unless($pendaftaran->mahasiswa_id === $request->user()->mahasiswa?->id, 403);

        $data = $request->validate([
            'jenis' => ['required', 'string', 'max:100'],
            'berkas' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $file = $data['berkas'];
        $path = $file->store('pendaftaran/'.$pendaftaran->id, 'local');

        PendaftaranBerkas::updateOrCreate(
            ['pendaftaran_sidang_id' => $pendaftaran->id, 'jenis' => $data['jenis']],
            [
                'nama_file' => $file->getClientOriginalName(),
                'original_filename' => $file->getClientOriginalName(),
                'path' => $path,
                'file_path' => $path,
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'status' => 'pending',
                'catatan_admin' => null,
                'mahasiswa_id' => $pendaftaran->mahasiswa_id,
                'uploaded_at' => now(),
            ]
        );

        return back()->with('status', 'Berkas berhasil diunggah dan menunggu review.');
    }

    public function uploadRevisi(Request $request, Sidang $sidang, RevisionService $revisionService): RedirectResponse
    {
        abort_unless($sidang->mahasiswa_id === $request->user()->mahasiswa?->id, 403);
        $revisionService->ensureAvailable($sidang);

        $data = $request->validate([
            'berkas' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        $file = $data['berkas'];
        $path = $file->store('revisi/'.$sidang->id, 'local');

        \DB::table('revisi_mahasiswa_uploads')->updateOrInsert(
            ['sidang_id' => $sidang->id, 'mahasiswa_id' => $sidang->mahasiswa_id],
            [
                'due_date' => now()->parse($sidang->finalized_at ?? now())->addDays(7)->toDateString(),
                'path' => $path,
                'nama_file' => $file->getClientOriginalName(),
                'status' => 'pending_review',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return back()->with('status', 'Revisi final berhasil diunggah.');
    }

    public function downloadBerkas(Request $request, PendaftaranBerkas $berkas)
    {
        $ownerId = $berkas->pendaftaranSidang->mahasiswa->user_id;
        abort_unless($request->user()->id === $ownerId || $request->user()->hasAnyRole(['admin', 'kaprodi']), 403);

        return Storage::disk('local')->download($berkas->path, $berkas->nama_file);
    }
}
