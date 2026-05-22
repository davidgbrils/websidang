<?php

namespace App\Services;

use App\Models\JadwalSidang;
use App\Models\PendaftaranSidang;
use App\Models\Sidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchedulingService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notification,
    ) {
    }

    public function createFromPendaftaran(PendaftaranSidang $pendaftaran, array $jadwal, array $penilai, int $actorId): Sidang
    {
        if ($pendaftaran->status !== 'tervalidasi') {
            throw ValidationException::withMessages(['pendaftaran' => 'Pendaftaran harus tervalidasi sebelum dijadwalkan.']);
        }

        $this->assertPenilaiComposition($penilai);
        $this->assertNoConflict($jadwal, array_column($penilai, 'dosen_id'));

        return DB::transaction(function () use ($pendaftaran, $jadwal, $penilai, $actorId) {
            $sidang = Sidang::create([
                'mahasiswa_id' => $pendaftaran->mahasiswa_id,
                'pendaftaran_sidang_id' => $pendaftaran->id,
                'periode' => $jadwal['periode'] ?? now()->format('Y'),
                'jenis_sidang' => $jadwal['jenis_sidang'] ?? 'skripsi',
                'status' => 'scheduled',
            ]);

            $sidang->jadwal()->create([
                'tanggal' => $jadwal['tanggal'],
                'jam_mulai' => $jadwal['jam_mulai'],
                'jam_selesai' => $jadwal['jam_selesai'] ?? null,
                'ruang_sidang_id' => $jadwal['ruang_sidang_id'] ?? null,
                'ruang' => $jadwal['ruang'] ?? null,
                'link_meeting' => $jadwal['link_meeting'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($penilai as $item) {
                $sidang->penilai()->attach($item['dosen_id'], [
                    'role' => $item['role'],
                    'honor_rate' => $item['honor_rate'] ?? 0,
                    'is_active' => true,
                ]);
            }

            $this->auditLog->record('jadwal.create', $sidang, [], ['actor_id' => $actorId]);

            return $sidang->load(['jadwal', 'penilai']);
        });
    }

    public function publish(JadwalSidang $jadwal, int $actorId): JadwalSidang
    {
        $dosenIds = $jadwal->sidang->penilai()->wherePivot('is_active', true)->pluck('dosens.id')->all();
        $this->assertNoConflict($jadwal->toArray(), $dosenIds, $jadwal->id);

        return DB::transaction(function () use ($jadwal, $actorId) {
            $before = $jadwal->toArray();
            $jadwal->update([
                'status' => 'published',
                'published_by' => $actorId,
                'published_at' => now(),
            ]);

            $jadwal->sidang->update(['status' => 'scheduled']);
            $this->auditLog->record('jadwal.publish', $jadwal, $before, $jadwal->fresh()->toArray());

            $users = $jadwal->sidang->penilai()->with('user')->get()->pluck('user')->filter();
            if ($jadwal->sidang->mahasiswa->user) {
                $users->push($jadwal->sidang->mahasiswa->user);
            }
            $this->notification->sendMany($users, 'jadwal_published', 'Jadwal sidang dipublish', 'Jadwal final sidang telah tersedia.');

            return $jadwal->fresh();
        });
    }

    public function reschedule(JadwalSidang $jadwal, array $data, string $alasan, int $actorId): JadwalSidang
    {
        $candidate = array_merge($jadwal->toArray(), $data);
        $dosenIds = $jadwal->sidang->penilai()->wherePivot('is_active', true)->pluck('dosens.id')->all();
        $this->assertNoConflict($candidate, $dosenIds, $jadwal->id);

        return DB::transaction(function () use ($jadwal, $data, $alasan, $actorId) {
            $before = $jadwal->toArray();
            $jadwal->update(array_merge($data, ['status' => 'rescheduled']));
            $jadwal->sidang->update(['status' => 'scheduled']);
            DB::table('jadwal_sidang_histories')->insert([
                'jadwal_sidang_id' => $jadwal->id,
                'before' => json_encode($before),
                'after' => json_encode($jadwal->fresh()->toArray()),
                'alasan' => $alasan,
                'changed_by' => $actorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->auditLog->record('jadwal.reschedule', $jadwal, $before, $jadwal->fresh()->toArray(), ['alasan' => $alasan]);

            return $jadwal->fresh();
        });
    }

    public function assertNoConflict(array $jadwal, array $dosenIds, ?int $ignoreJadwalId = null): void
    {
        $query = JadwalSidang::query()
            ->where('tanggal', $jadwal['tanggal'])
            ->where('jam_mulai', $jadwal['jam_mulai'])
            ->whereHas('sidang.penilai', fn ($q) => $q->whereIn('dosens.id', $dosenIds)->wherePivot('is_active', true));

        if ($ignoreJadwalId) {
            $query->whereKeyNot($ignoreJadwalId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages(['jadwal' => 'Dosen tidak boleh bentrok pada tanggal dan jam yang sama.']);
        }
    }

    private function assertPenilaiComposition(array $penilai): void
    {
        $normalized = collect($penilai)->map(fn ($item) => str_starts_with($item['role'], 'penguji') ? 'penguji' : $item['role']);
        $roles = $normalized->countBy();

        if (($roles['penguji'] ?? 0) !== 2 || ($roles['pembimbing'] ?? 0) !== 1 || count($penilai) !== 3) {
            throw ValidationException::withMessages(['penilai' => 'Komposisi penilai wajib 2 penguji dan 1 pembimbing.']);
        }
    }
}
