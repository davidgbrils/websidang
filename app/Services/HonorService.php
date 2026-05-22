<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\HonorRekap;
use Illuminate\Support\Facades\DB;

class HonorService
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }

    public function generateForPeriod(string $periode, int $actorId): int
    {
        $count = 0;

        Dosen::query()->each(function (Dosen $dosen) use ($periode, $actorId, &$count) {
            $rows = DB::table('sidang_penguji')
                ->join('sidangs', 'sidangs.id', '=', 'sidang_penguji.sidang_id')
                ->where('sidangs.status', 'finalized')
                ->where('sidangs.periode', $periode)
                ->where('sidang_penguji.dosen_id', $dosen->id)
                ->where('sidang_penguji.is_active', true)
                ->select('sidang_penguji.role', 'sidang_penguji.honor_rate')
                ->get();

            $pengujiCount = $rows->whereIn('role', ['penguji', 'penguji_1', 'penguji_2'])->count();
            $pembimbingCount = $rows->where('role', 'pembimbing')->count();
            $total = $rows->sum('honor_rate');

            HonorRekap::updateOrCreate(
                ['dosen_id' => $dosen->id, 'periode' => $periode],
                [
                    'jumlah_sidang' => $rows->count(),
                    'jumlah_sidang_penguji' => $pengujiCount,
                    'jumlah_sidang_pembimbing' => $pembimbingCount,
                    'total_honor' => $total,
                    'status' => 'generated',
                    'generated_by' => $actorId,
                    'generated_at' => now(),
                ]
            );

            $count++;
        });

        $this->auditLog->record('honor.generate', null, [], ['periode' => $periode, 'rows' => $count]);

        return $count;
    }
}
