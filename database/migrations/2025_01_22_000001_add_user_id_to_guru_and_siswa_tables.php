<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('guru', function (Blueprint $table) {
            if (!Schema::hasColumn('guru', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('guru_id');
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');
            }
        });

        Schema::table('siswas', function (Blueprint $table) {
            if (!Schema::hasColumn('siswas', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('siswa_id');
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('guru', function (Blueprint $table) {
            if (Schema::hasColumn('guru', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });

        Schema::table('siswas', function (Blueprint $table) {
            if (Schema::hasColumn('siswas', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};