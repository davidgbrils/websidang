<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\NilaiSidang;
use App\Models\Sidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScoringService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notification,
    ) {
    }

    public function submit(Sidang $sidang, Dosen $dosen, array $komponen, ?string $catatan = null): NilaiSidang
    {
        $isPenilai = $sidang->penilai()
            ->where('dosens.id', $dosen->id)
            ->wherePivot('is_active', true)
            ->exists();

        if (! $isPenilai) {
            throw ValidationException::withMessages(['dosen' => 'Dosen bukan penilai sidang ini.']);
        }

        $nilai = NilaiSidang::updateOrCreate(
            ['sidang_id' => $sidang->id, 'dosen_id' => $dosen->id],
            ['komponen' => $komponen, 'catatan' => $catatan, 'status' => 'submitted', 'submitted_at' => now()]
        );

        $this->auditLog->record('nilai.submit', $nilai, [], $nilai->toArray());

        return $nilai;
    }

    public function publish(Sidang $sidang, int $actorId, ?string $publishAt = null): array
    {
        $nilai = $sidang->nilai()->where('status', 'submitted')->get();

        if ($nilai->count() < 3) {
            throw ValidationException::withMessages(['nilai' => 'Nilai dari 3 penilai harus lengkap sebelum publish.']);
        }

        $average = round($nilai->avg(fn (NilaiSidang $item) => collect($item->komponen)->avg()), 2);
        $grade = $this->grade($average);

        DB::table('nilai_publishes')->updateOrInsert(
            ['sidang_id' => $sidang->id],
            [
                'mahasiswa_id' => $sidang->mahasiswa_id,
                'rata_rata' => $average,
                'grade' => $grade,
                'status_publish' => $publishAt ? 'scheduled' : 'published',
                'publish_at' => $publishAt,
                'published_at' => $publishAt ? null : now(),
                'published_by' => $actorId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $this->auditLog->record('nilai.publish', $sidang, [], ['rata_rata' => $average, 'grade' => $grade, 'publish_at' => $publishAt]);

        if (! $publishAt && $sidang->mahasiswa->user) {
            $this->notification->send($sidang->mahasiswa->user, 'nilai_published', 'Nilai sidang dipublish', 'Nilai akhir sidang sudah dapat dilihat.');
        }

        return ['rata_rata' => $average, 'grade' => $grade];
    }

    private function grade(float $average): string
    {
        return match (true) {
            $average >= 85 => 'A',
            $average >= 80 => 'A-',
            $average >= 75 => 'B+',
            $average >= 70 => 'B',
            $average >= 65 => 'B-',
            default => 'C',
        };
    }
}
