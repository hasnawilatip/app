<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('test:siswa-performance', function () {
    $this->info('Testing Siswa Form Performance...');
    
    // Test NIS generation
    $this->info('Testing NIS generation...');
    $start = microtime(true);
    
    $lembaga = App\Models\Lembaga::first();
    if ($lembaga) {
        $nis = $lembaga->generateNis();
        $this->info("Generated NIS: {$nis}");
    } else {
        $this->info('No lembaga found');
    }
    
    $end = microtime(true);
    $time = round(($end - $start) * 1000, 2);
    $this->info("NIS Generation Time: {$time}ms");
    
    // Test wali murid query
    $this->info('Testing wali murid query...');
    $start = microtime(true);
    
    $wali = App\Models\User::join('user_roles', 'users.id', '=', 'user_roles.user_id')
        ->where('user_roles.role_name', 'wali_murid')
        ->where('user_roles.is_active', true)
        ->count();
    
    $end = microtime(true);
    $time = round(($end - $start) * 1000, 2);
    $this->info("Found {$wali} wali murid records");
    $this->info("Wali Query Time: {$time}ms");
    
    $this->info('Performance test completed!');
})->purpose('Test siswa form performance after optimization');
