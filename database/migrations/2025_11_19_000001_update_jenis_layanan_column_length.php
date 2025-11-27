<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bimbingan_konselings', function (Blueprint $table) {
            $table->string('jenis_layanan', 50)->change();
        });
    }

    public function down()
    {
        Schema::table('bimbingan_konselings', function (Blueprint $table) {
            $table->string('jenis_layanan', 20)->change();
        });
    }
};