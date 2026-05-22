<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PendaftaranBerkas;
use App\Models\PendaftaranSidang;
use App\Models\Prodi;
use App\Models\Role;
use App\Models\User;
use App\Services\FileApprovalService;
use App\Services\SchedulingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SmsBackendFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_roles_allow_admin_to_preview_role_pages_but_block_mahasiswa_from_admin_dashboard(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/mahasiswa/dashboard')->assertOk();
        $this->actingAs($mahasiswa)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_mahasiswa_registration_creates_user_profile_and_role(): void
    {
        $this->seed();

        $response = $this->post('/register-mahasiswa', [
            'name' => 'Raka Wijaya',
            'nim' => '2026123001',
            'phone' => '081234567890',
            'email' => 'raka@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'raka@example.test', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('mahasiswas', ['nim' => '2026123001', 'email' => 'raka@example.test']);
        $this->assertTrue(User::where('email', 'raka@example.test')->first()->hasRole('mahasiswa'));
    }

    public function test_file_approval_updates_status_and_creates_notification(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $berkas = PendaftaranBerkas::firstOrFail();
        $berkas->update(['status' => 'pending']);

        $this->actingAs($admin);
        app(FileApprovalService::class)->approve($berkas, $admin->id);

        $this->assertDatabaseHas('pendaftaran_berkas', ['id' => $berkas->id, 'status' => 'approved']);
        $this->assertDatabaseHas('notifikasis', ['type' => 'berkas_approved']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'berkas.approve']);
    }

    public function test_scheduling_rejects_incomplete_examiner_composition(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $pendaftaran = PendaftaranSidang::firstOrFail();
        $dosen = Dosen::take(2)->get();

        $this->actingAs($admin);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(SchedulingService::class)->createFromPendaftaran(
            $pendaftaran,
            ['tanggal' => now()->addDays(10)->toDateString(), 'jam_mulai' => '13:00', 'ruang' => 'R-302'],
            [
                ['dosen_id' => $dosen[0]->id, 'role' => 'penguji'],
                ['dosen_id' => $dosen[1]->id, 'role' => 'penguji'],
            ],
            $admin->id
        );
    }

    public function test_user_can_have_multiple_custom_roles(): void
    {
        $this->seed();

        $user = User::create([
            'name' => 'Multi Role',
            'email' => 'multi@example.test',
            'password' => Hash::make('password'),
            'role' => 'dosen_penguji',
        ]);

        $user->roles()->attach(Role::whereIn('name', ['dosen_penguji', 'dosen_pembimbing'])->pluck('id'));

        $this->assertTrue($user->fresh()->hasAnyRole(['dosen_pembimbing']));
    }

    public function test_seeded_demo_pages_render_for_admin_operator_and_mahasiswa(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $operator = User::where('role', 'operator')->firstOrFail();
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $penguji = User::where('role', 'dosen_penguji')->firstOrFail();
        $pembimbing = User::where('role', 'dosen_pembimbing')->firstOrFail();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Admin SMS 1');
        $this->actingAs($admin)->get('/admin/pendaftaran-berkas')->assertOk()->assertSee('Pendaftaran');
        $this->actingAs($admin)->get('/admin/penjadwalan-sidang')->assertOk()->assertSee('Penjadwalan Sidang');
        $this->actingAs($admin)->get('/admin/penilaian-publish-nilai')->assertOk()->assertSee('Publish Nilai');
        $this->actingAs($admin)->get('/admin/sidang-berlangsung')->assertOk()->assertSee('Sidang Berlangsung');
        $this->actingAs($operator)->get('/admin/dashboard')->assertOk()->assertSee('Operator Prodi');
        $this->actingAs($mahasiswa)->get('/mahasiswa/dashboard')->assertOk()->assertSee('Mahasiswa SMS 1');
        $this->actingAs($mahasiswa)->get('/mahasiswa/profil')->assertOk()->assertSee('2026001001');
        $this->actingAs($mahasiswa)->get('/mahasiswa/jadwal-sidang')->assertOk()->assertSee('Jadwal Terpublikasi');
        $this->actingAs($mahasiswa)->get('/mahasiswa/berkas-persyaratan')->assertOk()->assertSee('Berkas Persyaratan');
        $this->actingAs($mahasiswa)->get('/mahasiswa/revisi-sidang')->assertOk()->assertSee('Revisi Sidang');
        $this->actingAs($penguji)->get('/dosen-penguji/jadwal-menguji')->assertOk()->assertSee('Jadwal Menguji');
        $this->actingAs($penguji)->get('/dosen-penguji/penilaian-sidang')->assertOk()->assertSee('Formulir Penilaian');
        $this->actingAs($pembimbing)->get('/dosen-pembimbing/jadwal-sidang')->assertOk()->assertSee('Jadwal Mendampingi');
        $this->actingAs($pembimbing)->get('/dosen-pembimbing/penilaian-sidang')->assertOk()->assertSee('Formulir Nilai Pembimbing');
    }

    public function test_all_primary_role_pages_render_without_frontend_route_errors(): void
    {
        $this->seed();

        $pages = [
            'admin' => [
                '/admin/dashboard',
                '/admin/master-data',
                '/admin/pendaftaran-berkas',
                '/admin/chat-berkas',
                '/admin/penjadwalan-sidang',
                '/admin/import-excel-jadwal',
                '/admin/perubahan-jadwal',
                '/admin/perubahan-penguji',
                '/admin/sidang-berlangsung',
                '/admin/penilaian-publish-nilai',
                '/admin/revisi-sidang',
                '/admin/dokumen-template',
                '/admin/rekap-honor',
                '/admin/laporan',
                '/admin/notifikasi',
                '/admin/audit-log',
                '/admin/pengaturan',
            ],
            'mahasiswa' => [
                '/mahasiswa/dashboard',
                '/mahasiswa/pendaftaran-sidang',
                '/mahasiswa/berkas-persyaratan',
                '/mahasiswa/jadwal-sidang',
                '/mahasiswa/nilai-sidang',
                '/mahasiswa/revisi-sidang',
                '/mahasiswa/notifikasi',
                '/mahasiswa/profil',
            ],
            'dosen_penguji' => [
                '/dosen-penguji/dashboard',
                '/dosen-penguji/jadwal-menguji',
                '/dosen-penguji/jadwal-sidang',
                '/dosen-penguji/mahasiswa-diuji',
                '/dosen-penguji/formulir-sidang',
                '/dosen-penguji/penilaian-sidang',
                '/dosen-penguji/revisi-mahasiswa',
                '/dosen-penguji/notifikasi',
                '/dosen-penguji/profil',
            ],
            'dosen_pembimbing' => [
                '/dosen-pembimbing/dashboard',
                '/dosen-pembimbing/bimbingan-mahasiswa',
                '/dosen-pembimbing/mahasiswa-bimbingan',
                '/dosen-pembimbing/persetujuan-sidang',
                '/dosen-pembimbing/jadwal-sidang',
                '/dosen-pembimbing/jadwal-sidang-bimbingan',
                '/dosen-pembimbing/penilaian-sidang',
                '/dosen-pembimbing/form-nilai',
                '/dosen-pembimbing/form-revisi',
                '/dosen-pembimbing/notifikasi',
                '/dosen-pembimbing/profil',
            ],
            'kaprodi' => [
                '/kaprodi/dashboard',
                '/kaprodi/kuota-bimbingan',
                '/kaprodi/monitoring-beban-dosen',
                '/kaprodi/monitoring-sidang',
                '/kaprodi/jadwal-sidang',
                '/kaprodi/rekap-sidang',
                '/kaprodi/laporan-kelulusan',
                '/kaprodi/laporan',
                '/kaprodi/kinerja-dosen',
                '/kaprodi/notifikasi',
                '/kaprodi/profil',
            ],
            'staff' => [
                '/staff/dashboard',
                '/staff/persiapan-ruangan',
                '/staff/jadwal-sidang-hari-ini',
                '/staff/presensi-sidang',
                '/staff/dokumen-pendukung',
                '/staff/notifikasi',
                '/staff/profil',
            ],
        ];

        foreach ($pages as $role => $urls) {
            $user = User::where('role', $role)->firstOrFail();
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
    }

    public function test_priority_flow_is_connected_to_database_end_to_end(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $mahasiswaRole = Role::where('name', 'mahasiswa')->firstOrFail();
        $penguji = Dosen::whereHas('user', fn ($query) => $query->where('role', 'dosen_penguji'))->take(2)->get();
        $pembimbing = Dosen::whereHas('user', fn ($query) => $query->where('role', 'dosen_pembimbing'))->firstOrFail();
        $prodi = Prodi::firstOrFail();

        $mahasiswaUser = User::create([
            'name' => 'Mahasiswa Flow',
            'email' => 'flow@example.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'is_active' => true,
            'status' => 'active',
        ]);
        $mahasiswaUser->roles()->attach($mahasiswaRole);
        $mahasiswa = Mahasiswa::create([
            'user_id' => $mahasiswaUser->id,
            'prodi_id' => $prodi->id,
            'pembimbing_id' => $pembimbing->id,
            'nim' => '2026999001',
            'nama' => 'Mahasiswa Flow',
            'email' => 'flow@example.test',
            'judul_skripsi' => 'Aplikasi Monitoring Sidang End to End',
            'status' => 'active',
        ]);

        $this->actingAs($mahasiswaUser)
            ->post('/mahasiswa/pendaftaran-sidang', [
                'judul_skripsi' => 'Aplikasi Monitoring Sidang End to End',
                'abstrak' => 'Abstrak demo',
                'preferensi_jadwal' => 'Pagi',
            ])
            ->assertSessionHas('status');

        $pendaftaran = PendaftaranSidang::where('mahasiswa_id', $mahasiswa->id)->firstOrFail();

        foreach (['transkrip', 'krs', 'draft_skripsi'] as $jenis) {
            $this->actingAs($mahasiswaUser)
                ->post("/mahasiswa/pendaftaran/{$pendaftaran->id}/berkas", [
                    'jenis' => $jenis,
                    'berkas' => UploadedFile::fake()->create("{$jenis}.pdf", 100, 'application/pdf'),
                ])
                ->assertSessionHas('status');
        }

        $pendaftaran->berkas()->each(function (PendaftaranBerkas $berkas) use ($admin) {
            $this->actingAs($admin)
                ->post("/admin/berkas/{$berkas->id}/approve")
                ->assertSessionHas('status');
        });

        $this->actingAs($admin)
            ->post("/admin/pendaftaran/{$pendaftaran->id}/validate")
            ->assertSessionHas('status');

        $this->actingAs($admin)
            ->post("/admin/pendaftaran/{$pendaftaran->id}/jadwal", [
                'tanggal' => now()->addDays(14)->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '09:30',
                'ruang' => 'Ruang Demo',
                'penguji_1_id' => $penguji[0]->id,
                'penguji_2_id' => $penguji[1]->id,
                'pembimbing_id' => $pembimbing->id,
            ])
            ->assertSessionHas('status');

        $sidang = $pendaftaran->fresh()->sidang()->with('jadwal')->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/jadwal/{$sidang->jadwal->id}/publish")
            ->assertSessionHas('status');

        foreach ([$penguji[0], $penguji[1]] as $dosen) {
            $this->actingAs($dosen->user)
                ->post("/dosen-penguji/sidang/{$sidang->id}/nilai", [
                    'komponen' => ['presentasi' => 85, 'penguasaan_materi' => 86, 'kualitas_laporan' => 87],
                    'catatan' => 'Baik',
                ])
                ->assertSessionHas('status');

            $this->actingAs($dosen->user)
                ->post("/dosen-penguji/sidang/{$sidang->id}/revisi", [
                    'catatan_revisi' => 'Perbaiki format referensi.',
                ])
                ->assertSessionHas('status');
        }

        $this->actingAs($pembimbing->user)
            ->post("/dosen-pembimbing/sidang/{$sidang->id}/nilai", [
                'komponen' => ['presentasi' => 90, 'penguasaan_materi' => 91, 'kualitas_laporan' => 92],
                'catatan' => 'Layak publish',
            ])
            ->assertSessionHas('status');

        $this->actingAs($admin)
            ->post("/admin/sidang/{$sidang->id}/nilai/publish")
            ->assertSessionHas('status');

        $this->actingAs($mahasiswaUser)
            ->get('/mahasiswa/nilai-sidang')
            ->assertOk()
            ->assertSee('Nilai Dipublish');

        $this->actingAs($admin)
            ->post("/admin/sidang/{$sidang->id}/status", ['status' => 'clear'])
            ->assertSessionHas('status');
        $this->actingAs($admin)
            ->post("/admin/sidang/{$sidang->id}/status", ['status' => 'finalized', 'override' => 1])
            ->assertSessionHas('status');

        $this->actingAs($mahasiswaUser)
            ->post("/mahasiswa/sidang/{$sidang->id}/revisi/upload", [
                'berkas' => UploadedFile::fake()->create('revisi-final.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('nilai_publishes', ['sidang_id' => $sidang->id, 'status_publish' => 'published']);
        $this->assertDatabaseHas('revisi_mahasiswa_uploads', ['sidang_id' => $sidang->id, 'status' => 'pending_review']);
    }
}
