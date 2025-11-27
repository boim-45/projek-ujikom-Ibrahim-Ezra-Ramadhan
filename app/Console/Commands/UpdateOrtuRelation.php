<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Orangtua;

class UpdateOrtuRelation extends Command
{
    protected $signature = 'ortu:update-relation';
    protected $description = 'Update user-orangtua relation';

    public function handle()
    {
        $this->info('Updating user-orangtua relations...');
        
        $ortuUsers = User::where('level', 'ortu')->get();
        $updated = 0;
        
        foreach ($ortuUsers as $user) {
            $orangtua = Orangtua::where('user_id', $user->user_id)->first();
            
            if (!$orangtua) {
                $this->warn("Orangtua not found for user {$user->username}");
            } else {
                $this->info("User {$user->username} connected to orangtua_id {$orangtua->orangtua_id} with siswa_id {$orangtua->siswa_id}");
                $updated++;
            }
        }
        
        $this->info("Checked {$updated} user-orangtua relations.");
        return 0;
    }
}