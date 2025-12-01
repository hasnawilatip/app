<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Hash;

class UpdateSuperAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'superadmin:password {--email=superadmin@madrasah.com} {--password=admin123}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update superadmin password or create superadmin if not exists';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');

        $this->info("Looking for superadmin with email: {$email}");

        // First check if user exists
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->info("Superadmin user not found. Creating new superadmin...");
            
            // Create new superadmin user
            $user = User::create([
                'name' => 'Super Administrator',
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'status' => 1,
            ]);
            
            $this->info("Created new user with ID: {$user->id}");
        } else {
            $this->info("Found existing user: {$user->name} (ID: {$user->id})");
        }

        // Update password
        $user->update([
            'password' => Hash::make($password),
            'status' => 1,
        ]);

        $this->info("Password updated successfully!");

        // Check if user has superadmin role
        $hasAdminRole = UserRole::where('user_id', $user->id)
            ->whereIn('role_name', ['superadmin', 'admin'])
            ->exists();

        if (!$hasAdminRole) {
            $this->info("Adding superadmin role...");
            
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => 'superadmin',
                'lembaga_id' => null, // Super admin has access to all
                'status' => 1,
            ]);
            
            $this->info("Superadmin role added!");
        } else {
            $this->info("User already has admin role.");
        }

        $this->info("✅ Superadmin setup completed!");
        $this->info("Email: {$email}");
        $this->info("Password: {$password}");
        
        return Command::SUCCESS;
    }
}
