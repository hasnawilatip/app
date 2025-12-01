<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:superadmin {name?} {email?} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a super admin user';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $name = $this->argument('name') ?: $this->ask('Nama Super Admin', 'Super Admin');
        $email = $this->argument('email') ?: $this->ask('Email', 'admin@fajrulhidayah.sch.id');
        $password = $this->argument('password') ?: $this->secret('Password (default: admin123)') ?: 'admin123';

        // Check if user already exists
        if (DB::table('users')->where('email', $email)->exists()) {
            $this->error('User dengan email ini sudah ada!');
            return Command::FAILURE;
        }

        // Create user
        $userId = DB::table('users')->insertGetId([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create admin role
        DB::table('user_roles')->insert([
            'user_id' => $userId,
            'role_name' => 'admin',
            'lembaga_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->info('Super Admin berhasil dibuat!');
        $this->line('Email: ' . $email);
        $this->line('Password: ' . $password);
        $this->line('Role: Super Admin');
        
        return Command::SUCCESS;
    }
}
