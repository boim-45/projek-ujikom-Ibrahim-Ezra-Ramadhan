<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Siswa;

return new class extends Migration
{
    public function up()
    {
        // Update users table to ensure siswa_id is properly linked
        $siswaUsers = User::where('level', 'siswa')->get();
        
        foreach ($siswaUsers as $user) {
            // Find siswa by NIS (assuming username is NIS)
            $siswa = Siswa::where('nis', $user->username)->first();
            
            if ($siswa && !$user->siswa_id) {
                $user->siswa_id = $siswa->siswa_id;
                $user->save();
            }
        }
    }

    public function down()
    {
        // Reset siswa_id for siswa users
        User::where('level', 'siswa')->update(['siswa_id' => null]);
    }
};