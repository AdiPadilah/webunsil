<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('skripsi_monitorings')) {
            Schema::create('skripsi_monitorings', function (Blueprint $table): void {
                $table->id();
                $table->string('nama_mahasiswa');
                $table->string('npm', 50)->index();
                $table->string('angkatan', 20)->index();
                $table->text('judul_skripsi')->nullable();
                $table->string('konsentrasi', 100)->nullable()->index();
                $table->string('pembimbing_1')->nullable();
                $table->string('pembimbing_2')->nullable();
                $table->string('penguji_1')->nullable();
                $table->string('penguji_2')->nullable();
                $table->string('status', 100)->default('Penentuan Pembimbing')->index();
                $table->text('catatan')->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('administrasi_surats')) {
            Schema::create('administrasi_surats', function (Blueprint $table): void {
                $table->id();
                $table->string('jenis', 30)->default('umum')->index();
                $table->foreignId('skripsi_monitoring_id')
                    ->nullable()
                    ->constrained('skripsi_monitorings')
                    ->nullOnDelete();
                $table->string('nomor_surat')->nullable();
                $table->string('lampiran')->default('-');
                $table->date('tanggal_surat')->nullable();
                $table->string('perihal', 500)->nullable();
                $table->text('kepada')->nullable();
                $table->longText('isi_surat')->nullable();
                $table->string('jenis_kegiatan', 100)->nullable();
                $table->string('nama_mahasiswa')->nullable();
                $table->string('npm', 50)->nullable();
                $table->string('angkatan', 20)->nullable();
                $table->text('judul_skripsi')->nullable();
                $table->date('tanggal_kegiatan')->nullable();
                $table->string('waktu_kegiatan', 120)->nullable();
                $table->string('tempat_kegiatan', 500)->nullable();
                $table->json('penerima_dosen')->nullable();
                $table->string('alamat_kop', 500)->nullable();
                $table->string('penandatangan_nama')->default('Andhy Romdani, S.T., M.Eng., Ph.D.');
                $table->string('penandatangan_nip', 100)->nullable();
                $table->string('penandatangan_jabatan')->default('Ketua Program Studi Teknik Sipil');
                $table->string('kota_terbit', 120)->default('Tasikmalaya');
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'administrasi_lecturers')) {
                $table->json('administrasi_lecturers')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'administrasi_concentrations')) {
                $table->json('administrasi_concentrations')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $cols = array_values(array_filter([
                Schema::hasColumn('site_settings', 'administrasi_lecturers') ? 'administrasi_lecturers' : null,
                Schema::hasColumn('site_settings', 'administrasi_concentrations') ? 'administrasi_concentrations' : null,
            ]));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('administrasi_surats');
        Schema::dropIfExists('skripsi_monitorings');
    }
};
