<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active')->after('is_active');
            }
        });

        Schema::table('prodis', function (Blueprint $table) {
            if (! Schema::hasColumn('prodis', 'status')) {
                $table->string('status')->default('active')->after('is_active');
            }
        });

        Schema::table('dosens', function (Blueprint $table) {
            if (! Schema::hasColumn('dosens', 'nidn_nip')) {
                $table->string('nidn_nip')->nullable()->after('prodi_id');
            }
            if (! Schema::hasColumn('dosens', 'phone')) {
                $table->string('phone')->nullable()->after('telepon');
            }
            if (! Schema::hasColumn('dosens', 'status_aktif')) {
                $table->string('status_aktif')->default('active')->after('is_active');
            }
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            if (! Schema::hasColumn('mahasiswas', 'phone')) {
                $table->string('phone')->nullable()->after('telepon');
            }
            if (! Schema::hasColumn('mahasiswas', 'status')) {
                $table->string('status')->default('active')->after('judul_skripsi');
            }
        });

        Schema::table('staffs', function (Blueprint $table) {
            if (! Schema::hasColumn('staffs', 'phone')) {
                $table->string('phone')->nullable()->after('telepon');
            }
            if (! Schema::hasColumn('staffs', 'role_petugas')) {
                $table->string('role_petugas')->nullable()->after('unit');
            }
            if (! Schema::hasColumn('staffs', 'status')) {
                $table->string('status')->default('active')->after('is_active');
            }
        });

        Schema::create('jenis_berkas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->boolean('wajib')->default(true);
            $table->string('format_allowed')->default('pdf,doc,docx');
            $table->unsignedInteger('max_size')->default(10240);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('periode_sidangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('dosen_kuota_bimbingans', function (Blueprint $table) {
            if (! Schema::hasColumn('dosen_kuota_bimbingans', 'prodi_id')) {
                $table->foreignId('prodi_id')->nullable()->after('dosen_id')->constrained('prodis')->nullOnDelete();
            }
            if (! Schema::hasColumn('dosen_kuota_bimbingans', 'kuota_maksimal')) {
                $table->unsignedInteger('kuota_maksimal')->default(0)->after('kuota');
            }
            if (! Schema::hasColumn('dosen_kuota_bimbingans', 'jumlah_aktif')) {
                $table->unsignedInteger('jumlah_aktif')->default(0)->after('kuota_maksimal');
            }
            if (! Schema::hasColumn('dosen_kuota_bimbingans', 'catatan')) {
                $table->text('catatan')->nullable()->after('jumlah_aktif');
            }
        });

        Schema::table('pendaftaran_sidangs', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftaran_sidangs', 'prodi_id')) {
                $table->foreignId('prodi_id')->nullable()->after('mahasiswa_id')->constrained('prodis')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'pembimbing_id')) {
                $table->foreignId('pembimbing_id')->nullable()->after('prodi_id')->constrained('dosens')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'jenis_sidang')) {
                $table->string('jenis_sidang')->default('skripsi')->after('judul_skripsi');
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'periode')) {
                $table->string('periode')->nullable()->after('jenis_sidang');
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'validated_at')) {
                $table->timestamp('validated_at')->nullable()->after('submitted_at');
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'validated_by')) {
                $table->foreignId('validated_by')->nullable()->after('validated_at')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_sidangs', 'catatan')) {
                $table->text('catatan')->nullable()->after('verified_at');
            }
        });

        Schema::table('pendaftaran_berkas', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftaran_berkas', 'jenis_berkas_id')) {
                $table->foreignId('jenis_berkas_id')->nullable()->after('pendaftaran_sidang_id')->constrained('jenis_berkas')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_berkas', 'mahasiswa_id')) {
                $table->foreignId('mahasiswa_id')->nullable()->after('jenis_berkas_id')->constrained('mahasiswas')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_berkas', 'file_path')) {
                $table->string('file_path')->nullable()->after('jenis');
            }
            if (! Schema::hasColumn('pendaftaran_berkas', 'original_filename')) {
                $table->string('original_filename')->nullable()->after('file_path');
            }
            if (! Schema::hasColumn('pendaftaran_berkas', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->nullable()->after('reviewed_at');
            }
        });

        Schema::table('pendaftaran_chat_threads', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftaran_chat_threads', 'mahasiswa_id')) {
                $table->foreignId('mahasiswa_id')->nullable()->after('pendaftaran_sidang_id')->constrained('mahasiswas')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_chat_threads', 'admin_id')) {
                $table->foreignId('admin_id')->nullable()->after('mahasiswa_id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_chat_threads', 'last_message_at')) {
                $table->timestamp('last_message_at')->nullable()->after('status');
            }
        });

        Schema::table('pendaftaran_chat_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftaran_chat_messages', 'thread_id')) {
                $table->foreignId('thread_id')->nullable()->after('id')->constrained('pendaftaran_chat_threads')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_chat_messages', 'sender_id')) {
                $table->foreignId('sender_id')->nullable()->after('thread_id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('pendaftaran_chat_messages', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('attachment_path');
            }
        });

        Schema::table('ruang_sidangs', function (Blueprint $table) {
            if (! Schema::hasColumn('ruang_sidangs', 'link_meeting')) {
                $table->string('link_meeting')->nullable()->after('lokasi');
            }
            if (! Schema::hasColumn('ruang_sidangs', 'status')) {
                $table->string('status')->default('active')->after('is_active');
            }
        });

        Schema::table('sidangs', function (Blueprint $table) {
            if (! Schema::hasColumn('sidangs', 'prodi_id')) {
                $table->foreignId('prodi_id')->nullable()->after('mahasiswa_id')->constrained('prodis')->nullOnDelete();
            }
        });

        Schema::table('jadwal_sidangs', function (Blueprint $table) {
            if (! Schema::hasColumn('jadwal_sidangs', 'staff_id')) {
                $table->foreignId('staff_id')->nullable()->after('link_meeting')->constrained('staffs')->nullOnDelete();
            }
        });

        Schema::table('nilai_publishes', function (Blueprint $table) {
            if (! Schema::hasColumn('nilai_publishes', 'mahasiswa_id')) {
                $table->foreignId('mahasiswa_id')->nullable()->after('sidang_id')->constrained('mahasiswas')->nullOnDelete();
            }
            if (! Schema::hasColumn('nilai_publishes', 'status_publish')) {
                $table->string('status_publish')->default('draft')->after('grade');
            }
        });

        Schema::table('revisi_mahasiswa_uploads', function (Blueprint $table) {
            if (! Schema::hasColumn('revisi_mahasiswa_uploads', 'catatan_admin')) {
                $table->text('catatan_admin')->nullable()->after('status');
            }
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            if (! Schema::hasColumn('notifikasis', 'message')) {
                $table->text('message')->nullable()->after('body');
            }
            if (! Schema::hasColumn('notifikasis', 'link')) {
                $table->string('link')->nullable()->after('message');
            }
        });

        Schema::table('honor_rekaps', function (Blueprint $table) {
            if (! Schema::hasColumn('honor_rekaps', 'jumlah_sidang_penguji')) {
                $table->unsignedInteger('jumlah_sidang_penguji')->default(0)->after('jumlah_sidang');
            }
            if (! Schema::hasColumn('honor_rekaps', 'jumlah_sidang_pembimbing')) {
                $table->unsignedInteger('jumlah_sidang_pembimbing')->default(0)->after('jumlah_sidang_penguji');
            }
            if (! Schema::hasColumn('honor_rekaps', 'status')) {
                $table->string('status')->default('draft')->after('total_honor');
            }
            if (! Schema::hasColumn('honor_rekaps', 'generated_by')) {
                $table->foreignId('generated_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('audit_logs', 'role')) {
                $table->string('role')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('audit_logs', 'module')) {
                $table->string('module')->nullable()->after('action');
            }
            if (! Schema::hasColumn('audit_logs', 'description')) {
                $table->text('description')->nullable()->after('module');
            }
            if (! Schema::hasColumn('audit_logs', 'old_values')) {
                $table->json('old_values')->nullable()->after('description');
            }
            if (! Schema::hasColumn('audit_logs', 'new_values')) {
                $table->json('new_values')->nullable()->after('old_values');
            }
            if (! Schema::hasColumn('audit_logs', 'user_agent')) {
                $table->text('user_agent')->nullable()->after('ip_address');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_sidangs');
        Schema::dropIfExists('jenis_berkas');
    }
};
