<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Lembaga;
use Illuminate\Support\Facades\Hash;

class CreateTestUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test users for different roles';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Creating test users...');

        // Create super admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'status' => true,
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $admin->id, 'role_name' => 'admin'],
            [
                'lembaga_id' => null,
                'is_active' => true,
            ]
        );

        $this->info('✓ Super Admin created: admin@test.com / password');

        // Create lembaga admin user
        $lembaga = Lembaga::first();
        if ($lembaga) {
            $lembagaAdmin = User::updateOrCreate(
                ['email' => 'lembaga@test.com'],
                [
                    'name' => 'Admin Lembaga',
                    'password' => Hash::make('password'),
                    'lembaga_id' => $lembaga->id,
                    'status' => true,
                ]
            );

            UserRole::updateOrCreate(
                ['user_id' => $lembagaAdmin->id, 'role_name' => 'admin_lembaga'],
                [
                    'lembaga_id' => $lembaga->id,
                    'is_active' => true,
                ]
            );

            $this->info("✓ Lembaga Admin created: lembaga@test.com / password (Lembaga: {$lembaga->nama})");
        } else {
            $this->warn('No lembaga found, skipping lembaga admin creation');
        }

        $this->info('Test users created successfully!');
        return Command::SUCCESS;
    }
}
