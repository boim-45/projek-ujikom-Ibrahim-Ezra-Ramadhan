<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create GURU table
        if (!Schema::hasTable('guru')) {
            Schema::create('guru', function (Blueprint $table) {
                $table->id('guru_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('nip')->unique();
                $table->string('nama_guru');
                $table->enum('jenis_kelamin', ['L', 'P']);
                $table->string('bidang_studi');
                $table->string('email')->unique();
                $table->string('no_telp');
                $table->enum('status', ['aktif', 'non_aktif'])->default('aktif');
                $table->timestamps();
                
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');
            });
        }

        // Create SISWAS table
        if (!Schema::hasTable('siswas')) {
            Schema::create('siswas', function (Blueprint $table) {
                $table->id('siswa_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('nis')->unique();
                $table->string('nisn')->unique();
                $table->string('nama_siswa');
                $table->enum('jenis_kelamin', ['L', 'P']);
                $table->date('tanggal_lahir');
                $table->string('tempat_lahir');
                $table->text('alamat');
                $table->string('no_telp');
                $table->unsignedBigInteger('kelas_id');
                $table->string('foto')->nullable();
                $table->timestamps();
                
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');
            });
        }

        // Create KELAS table
        if (!Schema::hasTable('kelas')) {
            Schema::create('kelas', function (Blueprint $table) {
                $table->id('kelas_id');
                $table->string('nama_kelas');
                $table->string('tingkat');
                $table->unsignedBigInteger('wali_kelas_id')->nullable();
                $table->integer('kapasitas')->default(30);
                $table->timestamps();
            });
        }

        // Create TAHUN_AJARANS table
        if (!Schema::hasTable('tahun_ajarans')) {
            Schema::create('tahun_ajarans', function (Blueprint $table) {
                $table->id('tahun_ajaran_id');
                $table->string('kode_tahun')->unique();
                $table->string('tahun_ajaran');
                $table->enum('semester', ['ganjil', 'genap']);
                $table->boolean('status_aktif')->default(false);
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->timestamps();
            });
        }

        // Create JENIS_PELANGGARANS table
        if (!Schema::hasTable('jenis_pelanggarans')) {
            Schema::create('jenis_pelanggarans', function (Blueprint $table) {
                $table->id('jenis_pelanggaran_id');
                $table->string('nama_pelanggaran');
                $table->integer('poin');
                $table->enum('kategori', ['ringan', 'sedang', 'berat']);
                $table->text('deskripsi');
                $table->text('sanksi_rekomendasi');
                $table->timestamps();
            });
        }

        // Create JENIS_PRESTASIS table
        if (!Schema::hasTable('jenis_prestasis')) {
            Schema::create('jenis_prestasis', function (Blueprint $table) {
                $table->id('jenis_prestasi_id');
                $table->string('nama_prestasi');
                $table->integer('poin');
                $table->enum('kategori', ['akademik', 'non_akademik']);
                $table->text('deskripsi');
                $table->text('reward')->nullable();
                $table->timestamps();
            });
        }

        // Add foreign keys
        if (Schema::hasTable('siswas') && Schema::hasTable('kelas')) {
            Schema::table('siswas', function (Blueprint $table) {
                if (!Schema::hasColumn('siswas', 'kelas_id')) {
                    $table->unsignedBigInteger('kelas_id')->after('no_telp');
                }
                $table->foreign('kelas_id')->references('kelas_id')->on('kelas');
            });
        }

        if (Schema::hasTable('kelas') && Schema::hasTable('guru')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->foreign('wali_kelas_id')->references('guru_id')->on('guru')->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('jenis_prestasis');
        Schema::dropIfExists('jenis_pelanggarans');
        Schema::dropIfExists('tahun_ajarans');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('guru');
    }
};