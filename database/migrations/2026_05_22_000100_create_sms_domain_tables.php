<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['role_id', 'user_id']);
        });

        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('prodi_id')->nullable()->constrained('prodis')->nullOnDelete();
            $table->string('nidn')->nullable()->unique();
            $table->string('nip')->nullable()->unique();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('prodi_id')->nullable()->constrained('prodis')->nullOnDelete();
            $table->foreignId('pembimbing_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->string('nim')->unique();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('angkatan')->nullable();
            $table->string('judul_skripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('staffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('unit')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dosen_kuota_bimbingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->string('periode');
            $table->unsignedInteger('kuota')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['dosen_id', 'periode']);
        });

        Schema::create('parameter_sidangs', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->json('value')->nullable();
            $table->timestamps();
        });

        Schema::create('ruang_sidangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('lokasi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pendaftaran_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('judul_skripsi');
            $table->text('abstrak')->nullable();
            $table->string('preferensi_jadwal')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pendaftaran_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_sidang_id')->constrained('pendaftaran_sidangs')->cascadeOnDelete();
            $table->string('jenis');
            $table->string('nama_file');
            $table->string('path');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->string('status')->default('pending')->index();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pendaftaran_chat_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_sidang_id')->constrained('pendaftaran_sidangs')->cascadeOnDelete();
            $table->string('status')->default('open');
            $table->timestamps();
        });

        Schema::create('pendaftaran_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_chat_thread_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });

        Schema::create('sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('pendaftaran_sidang_id')->nullable()->constrained('pendaftaran_sidangs')->nullOnDelete();
            $table->string('periode')->nullable();
            $table->string('jenis_sidang')->default('skripsi');
            $table->string('status')->default('scheduled')->index();
            $table->timestamp('finalized_at')->nullable();
            $table->foreignId('finalized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwal_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai')->nullable();
            $table->foreignId('ruang_sidang_id')->nullable()->constrained('ruang_sidangs')->nullOnDelete();
            $table->string('ruang')->nullable();
            $table->string('link_meeting')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwal_sidang_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_sidang_id')->constrained('jadwal_sidangs')->cascadeOnDelete();
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->text('alasan')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('sidang_penguji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->string('role');
            $table->decimal('honor_rate', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['sidang_id', 'dosen_id', 'role']);
        });

        Schema::create('examiner_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_lama_id')->constrained('dosens')->restrictOnDelete();
            $table->foreignId('dosen_pengganti_id')->constrained('dosens')->restrictOnDelete();
            $table->string('role')->default('penguji');
            $table->text('alasan');
            $table->string('lampiran_path')->nullable();
            $table->string('status')->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('applied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('nilai_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->json('komponen');
            $table->text('catatan')->nullable();
            $table->string('status')->default('draft_form');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['sidang_id', 'dosen_id']);
        });

        Schema::create('nilai_publishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->decimal('rata_rata', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('revisi_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->text('catatan_revisi');
            $table->string('status')->default('submitted');
            $table->timestamps();
        });

        Schema::create('revisi_templates', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('path');
            $table->json('placeholder_mapping')->nullable();
            $table->boolean('is_active')->default(false);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('revisi_mahasiswa_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->date('due_date');
            $table->string('path')->nullable();
            $table->string('nama_file')->nullable();
            $table->string('status')->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('absen_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->string('role')->nullable();
            $table->boolean('hadir')->default(false);
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('dokumen_generateds', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('documentable');
            $table->string('type');
            $table->string('path');
            $table->string('format')->default('docx');
            $table->string('hash')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('body')->nullable();
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('honor_rekaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->string('periode');
            $table->unsignedInteger('jumlah_sidang')->default(0);
            $table->decimal('total_honor', 12, 2)->default(0);
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            $table->unique(['dosen_id', 'periode']);
        });

        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('filename');
            $table->string('status')->default('preview');
            $table->json('mapping')->nullable();
            $table->json('errors')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->nullableMorphs('auditable');
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'audit_logs',
            'import_logs',
            'honor_rekaps',
            'notifikasis',
            'dokumen_generateds',
            'absen_sidangs',
            'revisi_mahasiswa_uploads',
            'revisi_templates',
            'revisi_sidangs',
            'nilai_publishes',
            'nilai_sidangs',
            'examiner_changes',
            'sidang_penguji',
            'jadwal_sidang_histories',
            'jadwal_sidangs',
            'sidangs',
            'pendaftaran_chat_messages',
            'pendaftaran_chat_threads',
            'pendaftaran_berkas',
            'pendaftaran_sidangs',
            'ruang_sidangs',
            'parameter_sidangs',
            'dosen_kuota_bimbingans',
            'staffs',
            'mahasiswas',
            'dosens',
            'prodis',
            'role_user',
            'permission_role',
            'permissions',
            'roles',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        if (Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_active'));
        }
    }
};
