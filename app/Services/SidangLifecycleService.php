<?php

namespace App\Services;

use App\Models\Sidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SidangLifecycleService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly RevisionService $revisionService,
    ) {
    }

    public function setStatus(Sidang $sidang, string $status, int $actorId, bool $override = false): Sidang
    {
        if (! in_array($status, ['scheduled', 'ongoing', 'clear', 'finalized'], true)) {
            throw ValidationException::withMessages(['status' => 'Status sidang tidak valid.']);
        }

        if ($status === 'finalized' && ! $override) {
            $this->assertCanFinalize($sidang);
        }

        return DB::transaction(function () use ($sidang, $status, $actorId) {
            $before = $sidang->toArray();
            $sidang->update([
                'status' => $status,
                'finalized_at' => $status === 'finalized' ? now() : $sidang->finalized_at,
                'finalized_by' => $status === 'finalized' ? $actorId : $sidang->finalized_by,
            ]);

            if ($status === 'finalized') {
                $sidang->nilai()->where('status', 'submitted')->update(['status' => 'locked']);
                DB::table('revisi_sidangs')->where('sidang_id', $sidang->id)->where('status', 'submitted')->update(['status' => 'locked']);
                $this->revisionService->openUploadSlot($sidang->fresh());
            }

            $this->auditLog->record('sidang.status', $sidang, $before, $sidang->fresh()->toArray(), ['description' => "Status sidang diubah menjadi {$status}"]);

            return $sidang->fresh();
        });
    }

    private function assertCanFinalize(Sidang $sidang): void
    {
        if (! in_array($sidang->status, ['clear', 'finalized'], true)) {
            throw ValidationException::withMessages(['sidang' => 'Sidang harus berstatus Clear sebelum Finalized.']);
        }

        $activePenilai = $sidang->penilai()->wherePivot('is_active', true)->count();
        $submittedNilai = $sidang->nilai()->where('status', 'submitted')->count();
        $submittedRevisi = DB::table('revisi_sidangs')->where('sidang_id', $sidang->id)->where('status', 'submitted')->count();

        if ($activePenilai !== 3 || $submittedNilai < 3 || $submittedRevisi < 1) {
            throw ValidationException::withMessages(['sidang' => 'Nilai dari 3 penilai dan minimal 1 revisi harus lengkap sebelum finalisasi.']);
        }
    }
}
