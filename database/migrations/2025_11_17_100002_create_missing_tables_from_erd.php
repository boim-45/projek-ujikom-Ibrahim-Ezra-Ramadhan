<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create USERS table (if not exists)
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id('user_id');
                $table->string('username')->unique();
                $table->string('password');
                $table->string('nama_lengkap');
                $table->enum('level', ['admin', 'kepsek', 'guru', 'bk', 'kesiswaan', 'wali', 'siswa', 'ortu']);
                $table->boolean('can_verify')->default(false);
                $table->boolean('is_active')->default(true);
                $table->datetime('last_login')->nullable();
                $table->timestamps();
            });
        }

        // Create ORANGTUA table
        if (!Schema::hasTable('orangtua')) {
            Schema::create('orangtua', function (Blueprint $table) {
                $table->id('orangtua_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('siswa_id');
                $table->enum('hubungan', ['ayah', 'ibu', 'wali']);
                $table->string('nama_orangtua');
                $table->string('pekerjaan');
                $table->string('pendidikan');
                $table->string('no_telp');
                $table->text('alamat');
                $table->timestamps();
            });
        }

        // Create PELANGGARAN table
        if (!Schema::hasTable('pelanggarans')) {
            Schema::create('pelanggarans', function (Blueprint $table) {
                $table->id('pelanggaran_id');
                $table->unsignedBigInteger('siswa_id');
                $table->unsignedBigInteger('guru_pencatat');
                $table->unsignedBigInteger('jenis_pelanggaran_id');
                $table->unsignedBigInteger('tahun_ajaran_id');
                $table->integer('poin');
                $table->text('keterangan');
                $table->string('bukti_foto')->nullable();
                $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
                $table->unsignedBigInteger('guru_verifikator')->nullable();
                $table->text('catatan_verifikasi')->nullable();
                $table->date('tanggal');
                $table->timestamps();
            });
        }

        // Create PRESTASI table
        if (!Schema::hasTable('prestasis')) {
            Schema::create('prestasis', function (Blueprint $table) {
                $table->id('prestasi_id');
                $table->unsignedBigInteger('siswa_id');
                $table->unsignedBigInteger('guru_pencatat');
                $table->unsignedBigInteger('jenis_prestasi_id');
                $table->unsignedBigInteger('tahun_ajaran_id');
                $table->integer('poin');
                $table->text('keterangan');
                $table->enum('tingkat', ['sekolah', 'kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional']);
                $table->string('penghargaan');
                $table->string('bukti_dokumen')->nullable();
                $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
                $table->unsignedBigInteger('guru_verifikator')->nullable();
                $table->date('tanggal');
                $table->timestamps();
            });
        }

        // Create SANKSI table
        if (!Schema::hasTable('sanksis')) {
            Schema::create('sanksis', function (Blueprint $table) {
                $table->id('sanksi_id');
                $table->unsignedBigInteger('pelanggaran_id');
                $table->string('jenis_sanksi');
                $table->text('deskripsi_sanksi');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->enum('status', ['terjadwal', 'dikerjakan', 'selesai']);
                $table->text('catatan_pelaksanaan')->nullable();
                $table->unsignedBigInteger('guru_penanggunjawab')->nullable();
                $table->timestamps();
            });
        }

        // Create PELAKSANAAN_SANKSI table
        if (!Schema::hasTable('pelaksanaan_sanksi')) {
            Schema::create('pelaksanaan_sanksi', function (Blueprint $table) {
                $table->id('pelaksanaan_id');
                $table->unsignedBigInteger('sanksi_id');
                $table->date('tanggal_pelaksanaan');
                $table->text('deskripsi_pelaksanaan');
                $table->string('bukti_pelaksanaan')->nullable();
                $table->enum('status', ['belum_dilaksanakan', 'sedang_dilaksanakan', 'selesai']);
                $table->text('catatan')->nullable();
                $table->unsignedBigInteger('guru_pengawas')->nullable();
                $table->timestamps();
            });
        }

        // Create BIMBINGAN_KONSELING table
        if (!Schema::hasTable('bimbingan_konselings')) {
            Schema::create('bimbingan_konselings', function (Blueprint $table) {
                $table->id('bk_id');
                $table->unsignedBigInteger('siswa_id');
                $table->unsignedBigInteger('guru_konselor');
                $table->unsignedBigInteger('tahun_ajaran_id');
                $table->enum('jenis_layanan', ['konseling_individu', 'konseling_kelompok', 'bimbingan_klasikal', 'konsultasi']);
                $table->string('topik');
                $table->text('keluhan_masalah');
                $table->text('tindakan_solusi');
                $table->enum('status', ['berlangsung', 'selesai', 'ditunda']);
                $table->date('tanggal_konseling');
                $table->date('tanggal_tindak_lanjut')->nullable();
                $table->text('hasil_evaluasi')->nullable();
                $table->timestamps();
            });
        }

        // Create MONITORING_PELANGGARAN table
        if (!Schema::hasTable('monitoring_pelanggarans')) {
            Schema::create('monitoring_pelanggarans', function (Blueprint $table) {
                $table->id('monitoring_id');
                $table->unsignedBigInteger('pelanggaran_id');
                $table->unsignedBigInteger('guru_kepsek');
                $table->enum('status_monitoring', ['dalam_pengawasan', 'selesai', 'perlu_tindak_lanjut']);
                $table->text('catatan_monitoring');
                $table->date('tanggal_monitoring');
                $table->string('tindak_lanjut')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('monitoring_pelanggarans');
        Schema::dropIfExists('bimbingan_konselings');
        Schema::dropIfExists('pelaksanaan_sanksi');
        Schema::dropIfExists('sanksis');
        Schema::dropIfExists('prestasis');
        Schema::dropIfExists('pelanggarans');
        Schema::dropIfExists('orangtua');
    }
};