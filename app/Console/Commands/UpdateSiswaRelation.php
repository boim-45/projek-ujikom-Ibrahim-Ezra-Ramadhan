<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Siswa;

class UpdateSiswaRelation extends Command
{
    protected $signature = 'siswa:update-relation';
    protected $description = 'Update user-siswa relation based on NIS';

    public function handle()
    {
        $this->info('Updating user-siswa relations...');
        
        $siswaUsers = User::where('level', 'siswa')->get();
        $updated = 0;
        
        foreach ($siswaUsers as $user) {
            if (!$user->siswa_id) {
                $siswa = Siswa::where('nis', $user->username)->first();
                
                if ($siswa) {
                    $user->siswa_id = $siswa->siswa_id;
                    $user->save();
                    $updated++;
                    $this->info("Updated user {$user->username} with siswa_id {$siswa->siswa_id}");
                } else {
                    $this->warn("Siswa not found for user {$user->username}");
                }
            }
        }
        
        $this->info("Updated {$updated} user-siswa relations.");
        return 0;
    }
}