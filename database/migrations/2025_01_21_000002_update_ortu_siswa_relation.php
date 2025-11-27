<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Orangtua;
use App\Models\Siswa;

return new class extends Migration
{
    public function up()
    {
        // Ensure orangtua table has proper relations
        $ortuUsers = User::where('level', 'ortu')->get();
        
        foreach ($ortuUsers as $user) {
            // Check if orangtua record exists
            $orangtua = Orangtua::where('user_id', $user->user_id)->first();
            
            if (!$orangtua) {
                // Create orangtua record if not exists
                // This should be done manually by admin, but we can log it
                \Log::info("Orangtua record not found for user: " . $user->username);
            }
        }
    }

    public function down()
    {
        // Nothing to rollback
    }
};