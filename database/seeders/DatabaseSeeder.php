<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\JenisBerkas;
use App\Models\Mahasiswa;
use App\Models\PendaftaranBerkas;
use App\Models\PendaftaranSidang;
use App\Models\PeriodeSidang;
use App\Models\Permission;
use App\Models\Prodi;
use App\Models\Role;
use App\Models\Sidang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = collect([
            'master.manage' => 'Kelola master data',
            'pendaftaran.submit' => 'Submit pendaftaran sidang',
            'berkas.review' => 'Review berkas pendaftaran',
            'jadwal.manage' => 'Kelola jadwal sidang',
            'jadwal.publish' => 'Publish jadwal sidang',
            'penguji.change' => 'Ubah penguji sidang',
            'nilai.submit' => 'Submit nilai sidang',
            'nilai.publish' => 'Publish nilai sidang',
            'revisi.manage' => 'Kelola revisi sidang',
            'dokumen.generate' => 'Generate dokumen',
            'honor.view' => 'Lihat rekap honor',
            'audit.view' => 'Lihat audit log',
        ])->map(fn (string $label, string $name) => Permission::updateOrCreate(['name' => $name], ['label' => $label]));

        $rolePermissions = [
            'admin' => $permissions->keys()->all(),
            'operator' => ['berkas.review', 'jadwal.manage', 'jadwal.publish', 'penguji.change', 'nilai.publish', 'revisi.manage', 'dokumen.generate', 'honor.view', 'audit.view'],
            'mahasiswa' => ['pendaftaran.submit'],
            'dosen_penguji' => ['nilai.submit', 'revisi.manage'],
            'dosen_pembimbing' => ['nilai.submit', 'revisi.manage'],
            'kaprodi' => ['master.manage', 'jadwal.manage', 'honor.view'],
            'staff' => ['dokumen.generate'],
        ];

        $roles = collect([
            'admin' => 'Admin SMS',
            'operator' => 'Operator Prodi',
            'mahasiswa' => 'Mahasiswa SMS',
            'dosen_penguji' => 'Dosen Penguji',
            'dosen_pembimbing' => 'Dosen Pembimbing',
            'kaprodi' => 'Kaprodi SMS',
            'staff' => 'Staff SMS',
        ])->map(function (string $label, string $name) use ($permissions, $rolePermissions) {
            $role = Role::updateOrCreate(['name' => $name], ['label' => $label]);
            $role->permissions()->sync($permissions->only($rolePermissions[$name])->pluck('id')->all());

            return $role;
        });

        $prodi = Prodi::updateOrCreate(
            ['kode' => 'TI'],
            ['nama' => 'Teknik Informatika', 'is_active' => true, 'status' => 'active']
        );

        PeriodeSidang::updateOrCreate(
            ['nama' => '2026/2027'],
            ['tanggal_mulai' => now()->startOfYear()->toDateString(), 'tanggal_selesai' => now()->endOfYear()->toDateString(), 'status' => 'active']
        );

        foreach ([
            ['Transkrip Nilai', 'transkrip'],
            ['KRS Terakhir', 'krs'],
            ['Draft Skripsi', 'draft_skripsi'],
        ] as [$nama, $kode]) {
            JenisBerkas::updateOrCreate(
                ['nama' => $kode],
                ['deskripsi' => $nama, 'wajib' => true, 'format_allowed' => 'pdf,doc,docx', 'max_size' => 10240, 'status' => 'active']
            );
        }

        $users = [];
        foreach ($roles as $roleName => $role) {
            for ($i = 1; $i <= 2; $i++) {
                $emailRole = str_replace('_', '-', $roleName);
                $user = User::updateOrCreate(
                    ['email' => "{$emailRole}{$i}@sms.com"],
                    [
                        'name' => "{$role->label} {$i}",
                        'role' => $roleName,
                        'is_active' => true,
                        'status' => 'active',
                        'password' => Hash::make('password'),
                    ]
                );
                $user->roles()->syncWithoutDetaching([$role->id]);
                $users[$roleName][$i] = $user;
            }
        }

        $dosenA = Dosen::updateOrCreate(
            ['nidn' => '0010018001'],
            ['user_id' => $users['dosen_penguji'][1]->id, 'prodi_id' => $prodi->id, 'nidn_nip' => '0010018001', 'nama' => 'Dr. Farid Hidayat', 'email' => $users['dosen_penguji'][1]->email, 'telepon' => '081200000001', 'phone' => '081200000001', 'status_aktif' => 'active']
        );
        $dosenB = Dosen::updateOrCreate(
            ['nidn' => '0010018002'],
            ['user_id' => $users['dosen_penguji'][2]->id, 'prodi_id' => $prodi->id, 'nidn_nip' => '0010018002', 'nama' => 'Dr. Sari Lestari', 'email' => $users['dosen_penguji'][2]->email, 'telepon' => '081200000002', 'phone' => '081200000002', 'status_aktif' => 'active']
        );
        $pembimbing = Dosen::updateOrCreate(
            ['nidn' => '0010018003'],
            ['user_id' => $users['dosen_pembimbing'][1]->id, 'prodi_id' => $prodi->id, 'nidn_nip' => '0010018003', 'nama' => 'Dr. Budi Santoso', 'email' => $users['dosen_pembimbing'][1]->email, 'telepon' => '081200000003', 'phone' => '081200000003', 'status_aktif' => 'active']
        );
        Dosen::updateOrCreate(
            ['nidn' => '0010018004'],
            ['user_id' => $users['dosen_pembimbing'][2]->id, 'prodi_id' => $prodi->id, 'nidn_nip' => '0010018004', 'nama' => 'Dr. Rina Prameswari', 'email' => $users['dosen_pembimbing'][2]->email, 'telepon' => '081200000004', 'phone' => '081200000004', 'status_aktif' => 'active']
        );

        foreach ([1, 2] as $index) {
            \App\Models\Staff::updateOrCreate(
                ['user_id' => $users['staff'][$index]->id],
                [
                    'nama' => "Staff Sidang {$index}",
                    'email' => $users['staff'][$index]->email,
                    'telepon' => "08128880000{$index}",
                    'phone' => "08128880000{$index}",
                    'unit' => 'FTEN',
                    'role_petugas' => 'petugas_sidang',
                    'is_active' => true,
                    'status' => 'active',
                ]
            );
        }

        DB::table('dosen_kuota_bimbingans')->updateOrInsert(
            ['dosen_id' => $pembimbing->id, 'periode' => '2026/2027'],
            ['prodi_id' => $prodi->id, 'kuota' => 8, 'kuota_maksimal' => 8, 'jumlah_aktif' => 1, 'created_by' => $users['kaprodi'][1]->id, 'created_at' => now(), 'updated_at' => now()]
        );

        $mahasiswa = Mahasiswa::updateOrCreate(
            ['nim' => '2026001001'],
            [
                'user_id' => $users['mahasiswa'][1]->id,
                'prodi_id' => $prodi->id,
                'pembimbing_id' => $pembimbing->id,
                'nama' => 'Alya Putri',
                'email' => $users['mahasiswa'][1]->email,
                'telepon' => '081299900001',
                'phone' => '081299900001',
                'angkatan' => '2022',
                'judul_skripsi' => 'Sistem Manajemen Sidang Skripsi Berbasis Web',
                'status' => 'active',
            ]
        );
        Mahasiswa::updateOrCreate(
            ['nim' => '2026001002'],
            [
                'user_id' => $users['mahasiswa'][2]->id,
                'prodi_id' => $prodi->id,
                'pembimbing_id' => $pembimbing->id,
                'nama' => 'Rafi Nugraha',
                'email' => $users['mahasiswa'][2]->email,
                'telepon' => '081299900002',
                'phone' => '081299900002',
                'angkatan' => '2022',
                'judul_skripsi' => 'Sistem Informasi Monitoring Akademik',
                'status' => 'active',
            ]
        );

        $pendaftaran = PendaftaranSidang::updateOrCreate(
            ['mahasiswa_id' => $mahasiswa->id],
            [
                'judul_skripsi' => $mahasiswa->judul_skripsi,
                'prodi_id' => $prodi->id,
                'pembimbing_id' => $pembimbing->id,
                'jenis_sidang' => 'skripsi',
                'periode' => '2026/2027',
                'preferensi_jadwal' => 'Pagi',
                'status' => 'tervalidasi',
                'submitted_at' => now()->subDays(3),
                'validated_by' => $users['admin'][1]->id,
                'validated_at' => now()->subDay(),
                'verified_by' => $users['admin'][1]->id,
                'verified_at' => now()->subDay(),
            ]
        );

        foreach (['transkrip', 'krs', 'draft_skripsi'] as $jenis) {
            PendaftaranBerkas::updateOrCreate(
                ['pendaftaran_sidang_id' => $pendaftaran->id, 'jenis' => $jenis],
                [
                    'jenis_berkas_id' => JenisBerkas::where('nama', $jenis)->value('id'),
                    'mahasiswa_id' => $mahasiswa->id,
                    'nama_file' => "{$jenis}.pdf",
                    'original_filename' => "{$jenis}.pdf",
                    'path' => "dummy/{$jenis}.pdf",
                    'file_path' => "dummy/{$jenis}.pdf",
                    'mime' => 'application/pdf',
                    'size' => 120000,
                    'status' => 'approved',
                    'reviewed_by' => $users['admin'][1]->id,
                    'reviewed_at' => now()->subDay(),
                    'uploaded_at' => now()->subDays(3),
                ]
            );
        }

        DB::table('ruang_sidangs')->updateOrInsert(
            ['kode' => 'R-301'],
            ['nama' => 'Ruang Sidang 301', 'lokasi' => 'Gedung Utama', 'status' => 'active', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
        );

        DB::table('parameter_sidangs')->updateOrInsert(
            ['key' => 'bobot_nilai_default'],
            [
                'label' => 'Bobot Nilai Default',
                'value' => json_encode(['presentasi' => 30, 'penguasaan_materi' => 40, 'kualitas_laporan' => 30]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('parameter_sidangs')->updateOrInsert(
            ['key' => 'grade_rule_default'],
            [
                'label' => 'Grade Rule Default',
                'value' => json_encode(['A' => 85, 'A-' => 80, 'B+' => 75, 'B' => 70, 'B-' => 65, 'C' => 0]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $sidang = Sidang::updateOrCreate(
            ['mahasiswa_id' => $mahasiswa->id, 'pendaftaran_sidang_id' => $pendaftaran->id],
            ['prodi_id' => $prodi->id, 'periode' => '2026/2027', 'jenis_sidang' => 'skripsi', 'status' => 'scheduled']
        );

        $sidang->jadwal()->updateOrCreate(
            ['sidang_id' => $sidang->id],
            ['tanggal' => now()->addWeek()->toDateString(), 'jam_mulai' => '09:00', 'jam_selesai' => '10:30', 'ruang' => 'Ruang Sidang 301', 'status' => 'published', 'published_by' => $users['admin'][1]->id, 'published_at' => now()]
        );

        $sidang->penilai()->syncWithoutDetaching([
            $dosenA->id => ['role' => 'penguji', 'honor_rate' => 250000, 'is_active' => true],
            $dosenB->id => ['role' => 'penguji', 'honor_rate' => 250000, 'is_active' => true],
            $pembimbing->id => ['role' => 'pembimbing', 'honor_rate' => 200000, 'is_active' => true],
        ]);

        DB::table('notifikasis')->insertOrIgnore([
            'user_id' => $users['mahasiswa'][1]->id,
            'type' => 'jadwal_published',
            'title' => 'Jadwal sidang dipublish',
            'body' => 'Jadwal final sidang kamu sudah tersedia.',
            'message' => 'Jadwal final sidang kamu sudah tersedia.',
            'link' => '/mahasiswa/jadwal-sidang',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('revisi_templates')->updateOrInsert(
            ['nama' => 'Template Revisi Default'],
            ['path' => 'templates/revisi-default.docx', 'placeholder_mapping' => json_encode(['nama' => '{{nama}}', 'nim' => '{{nim}}']), 'is_active' => true, 'uploaded_by' => $users['admin'][1]->id, 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
