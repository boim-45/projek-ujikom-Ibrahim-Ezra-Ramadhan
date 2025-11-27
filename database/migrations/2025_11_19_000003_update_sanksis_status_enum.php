<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE `sanksis` MODIFY `status` ENUM('terjadwal', 'dikerjakan', 'selesai', 'direncanakan', 'proses') DEFAULT 'terjadwal'");
        
        DB::statement("ALTER TABLE `pelaksanaan_sanksi` MODIFY `status` ENUM('belum_dilaksanakan', 'sedang_dilaksanakan', 'selesai', 'terjadwal', 'proses', 'tuntas', 'dijadwal_ulang') DEFAULT 'terjadwal'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE `sanksis` MODIFY `status` ENUM('terjadwal', 'dikerjakan', 'selesai') DEFAULT 'terjadwal'");
        
        DB::statement("ALTER TABLE `pelaksanaan_sanksi` MODIFY `status` ENUM('belum_dilaksanakan', 'sedang_dilaksanakan', 'selesai') DEFAULT 'belum_dilaksanakan'");
    }
};
