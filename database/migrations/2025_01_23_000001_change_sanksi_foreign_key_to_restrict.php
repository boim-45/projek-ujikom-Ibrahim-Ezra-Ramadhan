<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sanksis', function (Blueprint $table) {
            $table->dropForeign(['pelanggaran_id']);
            $table->foreign('pelanggaran_id')
                  ->references('pelanggaran_id')
                  ->on('pelanggarans')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::table('sanksis', function (Blueprint $table) {
            $table->dropForeign(['pelanggaran_id']);
            $table->foreign('pelanggaran_id')
                  ->references('pelanggaran_id')
                  ->on('pelanggarans')
                  ->onDelete('cascade');
        });
    }
};
