<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Sidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExaminerChangeService
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }

    public function apply(Sidang $sidang, Dosen $lama, Dosen $pengganti, string $role, string $alasan, int $actorId): void
    {
        DB::transaction(function () use ($sidang, $lama, $pengganti, $role, $alasan, $actorId) {
            $current = DB::table('sidang_penguji')
                ->where('sidang_id', $sidang->id)
                ->where('dosen_id', $lama->id)
                ->where('role', $role)
                ->where('is_active', true)
                ->first();

            if (! $current) {
                throw ValidationException::withMessages(['dosen_lama_id' => 'Dosen lama tidak ditemukan pada sidang ini.']);
            }

            DB::table('sidang_penguji')->where('id', $current->id)->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);

            DB::table('sidang_penguji')->insert([
                'sidang_id' => $sidang->id,
                'dosen_id' => $pengganti->id,
                'role' => $role,
                'honor_rate' => $current->honor_rate,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('examiner_changes')->insert([
                'sidang_id' => $sidang->id,
                'dosen_lama_id' => $lama->id,
                'dosen_pengganti_id' => $pengganti->id,
                'role' => $role,
                'alasan' => $alasan,
                'status' => 'applied',
                'created_by' => $actorId,
                'applied_by' => $actorId,
                'applied_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->auditLog->record('penguji.change', $sidang, ['dosen_id' => $lama->id], ['dosen_id' => $pengganti->id], ['role' => $role, 'alasan' => $alasan]);
        });
    }
}
