<?php

namespace App\Services;

use App\Models\PendaftaranBerkas;
use Illuminate\Support\Facades\DB;

class FileApprovalService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notification,
    ) {
    }

    public function approve(PendaftaranBerkas $berkas, int $reviewerId): PendaftaranBerkas
    {
        return DB::transaction(function () use ($berkas, $reviewerId) {
            $before = $berkas->toArray();

            $berkas->update([
                'status' => 'approved',
                'catatan_admin' => null,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ]);

            $this->syncPendaftaranStatus($berkas);
            $this->auditLog->record('berkas.approve', $berkas, $before, $berkas->fresh()->toArray());

            $user = $berkas->pendaftaranSidang->mahasiswa->user;
            if ($user) {
                $this->notification->send($user, 'berkas_approved', 'Berkas disetujui', "Berkas {$berkas->jenis} telah disetujui.");
            }

            return $berkas->fresh();
        });
    }

    public function decline(PendaftaranBerkas $berkas, int $reviewerId, string $catatan): PendaftaranBerkas
    {
        return DB::transaction(function () use ($berkas, $reviewerId, $catatan) {
            $before = $berkas->toArray();

            $berkas->update([
                'status' => 'rejected',
                'catatan_admin' => $catatan,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ]);

            $berkas->pendaftaranSidang->update(['status' => 'revisi_berkas']);
            $this->auditLog->record('berkas.decline', $berkas, $before, $berkas->fresh()->toArray());

            $user = $berkas->pendaftaranSidang->mahasiswa->user;
            if ($user) {
                $this->notification->send($user, 'berkas_rejected', 'Berkas perlu revisi', $catatan);
            }

            return $berkas->fresh();
        });
    }

    private function syncPendaftaranStatus(PendaftaranBerkas $berkas): void
    {
        $pendaftaran = $berkas->pendaftaranSidang()->with('berkas')->first();

        if ($pendaftaran && $pendaftaran->berkas->isNotEmpty() && $pendaftaran->berkas->every(fn ($item) => $item->status === 'approved')) {
            $pendaftaran->update([
                'status' => 'tervalidasi',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);
        }
    }
}
