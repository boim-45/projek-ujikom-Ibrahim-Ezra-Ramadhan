<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kelas', function (Blueprint $table) {
            // Drop existing foreign key constraint
            $table->dropForeign(['wali_kelas_id']);
            
            // Add new foreign key constraint to users table
            $table->foreign('wali_kelas_id')->references('user_id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('kelas', function (Blueprint $table) {
            // Drop the users foreign key
            $table->dropForeign(['wali_kelas_id']);
            
            // Restore original foreign key to guru table
            $table->foreign('wali_kelas_id')->references('guru_id')->on('guru')->onDelete('set null');
        });
    }
};