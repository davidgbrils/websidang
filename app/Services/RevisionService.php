<?php

namespace App\Services;

use App\Models\Sidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RevisionService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notification,
    ) {
    }

    public function ensureAvailable(Sidang $sidang): void
    {
        if ($sidang->status !== 'finalized') {
            throw ValidationException::withMessages(['sidang' => 'Menu revisi hanya tersedia setelah sidang finalized.']);
        }
    }

    public function openUploadSlot(Sidang $sidang): void
    {
        $this->ensureAvailable($sidang);

        DB::table('revisi_mahasiswa_uploads')->updateOrInsert(
            ['sidang_id' => $sidang->id, 'mahasiswa_id' => $sidang->mahasiswa_id],
            ['due_date' => now()->parse($sidang->finalized_at ?? now())->addDays(7)->toDateString(), 'updated_at' => now(), 'created_at' => now()]
        );
    }

    public function approveUpload(int $uploadId, int $actorId, ?string $catatan = null): void
    {
        $this->reviewUpload($uploadId, $actorId, 'approved', $catatan);
    }

    public function rejectUpload(int $uploadId, int $actorId, string $catatan): void
    {
        $this->reviewUpload($uploadId, $actorId, 'rejected', $catatan);
    }

    public function markLateUploads(): int
    {
        return DB::table('revisi_mahasiswa_uploads')
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereIn('status', ['pending', 'pending_review'])
            ->update(['status' => 'late', 'updated_at' => now()]);
    }

    private function reviewUpload(int $uploadId, int $actorId, string $status, ?string $catatan = null): void
    {
        $upload = DB::table('revisi_mahasiswa_uploads')->where('id', $uploadId)->first();
        if (! $upload) {
            throw ValidationException::withMessages(['upload' => 'Upload revisi tidak ditemukan.']);
        }

        DB::table('revisi_mahasiswa_uploads')->where('id', $uploadId)->update([
            'status' => $status,
            'catatan_admin' => $catatan,
            'reviewed_by' => $actorId,
            'reviewed_at' => now(),
            'updated_at' => now(),
        ]);

        $sidang = Sidang::with('mahasiswa.user')->find($upload->sidang_id);
        if ($sidang?->mahasiswa?->user) {
            $this->notification->send(
                $sidang->mahasiswa->user,
                "revisi_{$status}",
                $status === 'approved' ? 'Revisi disetujui' : 'Revisi perlu diperbaiki',
                $catatan,
                ['sidang_id' => $sidang->id],
                '/mahasiswa/revisi-sidang'
            );
        }

        $this->auditLog->record("revisi.{$status}", $sidang, ['upload_id' => $uploadId], ['status' => $status, 'catatan' => $catatan]);
    }
}
