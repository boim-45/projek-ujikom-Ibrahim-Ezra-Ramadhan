<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add foreign keys to pelanggarans table
        if (Schema::hasTable('pelanggarans')) {
            Schema::table('pelanggarans', function (Blueprint $table) {
                $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('cascade');
                $table->foreign('guru_pencatat')->references('guru_id')->on('guru')->onDelete('cascade');
                $table->foreign('jenis_pelanggaran_id')->references('jenis_pelanggaran_id')->on('jenis_pelanggarans')->onDelete('cascade');
                $table->foreign('tahun_ajaran_id')->references('tahun_ajaran_id')->on('tahun_ajarans')->onDelete('cascade');
                $table->foreign('guru_verifikator')->references('guru_id')->on('guru')->onDelete('set null');
            });
        }

        // Add foreign keys to prestasis table
        if (Schema::hasTable('prestasis')) {
            Schema::table('prestasis', function (Blueprint $table) {
                $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('cascade');
                $table->foreign('guru_pencatat')->references('guru_id')->on('guru')->onDelete('cascade');
                $table->foreign('jenis_prestasi_id')->references('jenis_prestasi_id')->on('jenis_prestasis')->onDelete('cascade');
                $table->foreign('tahun_ajaran_id')->references('tahun_ajaran_id')->on('tahun_ajarans')->onDelete('cascade');
                $table->foreign('guru_verifikator')->references('guru_id')->on('guru')->onDelete('set null');
            });
        }

        // Add foreign keys to sanksis table
        if (Schema::hasTable('sanksis')) {
            Schema::table('sanksis', function (Blueprint $table) {
                $table->foreign('pelanggaran_id')->references('pelanggaran_id')->on('pelanggarans')->onDelete('cascade');
                $table->foreign('guru_penanggunjawab')->references('guru_id')->on('guru')->onDelete('set null');
            });
        }

        // Add foreign keys to pelaksanaan_sanksi table
        if (Schema::hasTable('pelaksanaan_sanksi')) {
            Schema::table('pelaksanaan_sanksi', function (Blueprint $table) {
                $table->foreign('sanksi_id')->references('sanksi_id')->on('sanksis')->onDelete('cascade');
                $table->foreign('guru_pengawas')->references('guru_id')->on('guru')->onDelete('set null');
            });
        }

        // Add foreign keys to bimbingan_konselings table
        if (Schema::hasTable('bimbingan_konselings')) {
            Schema::table('bimbingan_konselings', function (Blueprint $table) {
                $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('cascade');
                $table->foreign('guru_konselor')->references('guru_id')->on('guru')->onDelete('cascade');
                $table->foreign('tahun_ajaran_id')->references('tahun_ajaran_id')->on('tahun_ajarans')->onDelete('cascade');
            });
        }

        // Add foreign keys to monitoring_pelanggarans table
        if (Schema::hasTable('monitoring_pelanggarans')) {
            Schema::table('monitoring_pelanggarans', function (Blueprint $table) {
                $table->foreign('pelanggaran_id')->references('pelanggaran_id')->on('pelanggarans')->onDelete('cascade');
                $table->foreign('guru_kepsek')->references('guru_id')->on('guru')->onDelete('cascade');
            });
        }

        // Add foreign keys to orangtua table
        if (Schema::hasTable('orangtua')) {
            Schema::table('orangtua', function (Blueprint $table) {
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
                $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        // Drop foreign keys in reverse order
        if (Schema::hasTable('orangtua')) {
            Schema::table('orangtua', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropForeign(['siswa_id']);
            });
        }

        if (Schema::hasTable('monitoring_pelanggarans')) {
            Schema::table('monitoring_pelanggarans', function (Blueprint $table) {
                $table->dropForeign(['pelanggaran_id']);
                $table->dropForeign(['guru_kepsek']);
            });
        }

        if (Schema::hasTable('bimbingan_konselings')) {
            Schema::table('bimbingan_konselings', function (Blueprint $table) {
                $table->dropForeign(['siswa_id']);
                $table->dropForeign(['guru_konselor']);
                $table->dropForeign(['tahun_ajaran_id']);
            });
        }

        if (Schema::hasTable('pelaksanaan_sanksi')) {
            Schema::table('pelaksanaan_sanksi', function (Blueprint $table) {
                $table->dropForeign(['sanksi_id']);
                $table->dropForeign(['guru_pengawas']);
            });
        }

        if (Schema::hasTable('sanksis')) {
            Schema::table('sanksis', function (Blueprint $table) {
                $table->dropForeign(['pelanggaran_id']);
                $table->dropForeign(['guru_penanggunjawab']);
            });
        }

        if (Schema::hasTable('prestasis')) {
            Schema::table('prestasis', function (Blueprint $table) {
                $table->dropForeign(['siswa_id']);
                $table->dropForeign(['guru_pencatat']);
                $table->dropForeign(['jenis_prestasi_id']);
                $table->dropForeign(['tahun_ajaran_id']);
                $table->dropForeign(['guru_verifikator']);
            });
        }

        if (Schema::hasTable('pelanggarans')) {
            Schema::table('pelanggarans', function (Blueprint $table) {
                $table->dropForeign(['siswa_id']);
                $table->dropForeign(['guru_pencatat']);
                $table->dropForeign(['jenis_pelanggaran_id']);
                $table->dropForeign(['tahun_ajaran_id']);
                $table->dropForeign(['guru_verifikator']);
            });
        }
    }
};