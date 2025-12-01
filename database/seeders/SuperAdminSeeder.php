<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $superAdmins = [
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@madrasah.com',
                'password' => 'admin123',
            ],
            [
                'name' => 'System Administrator',
                'email' => 'admin@madrasah.com', 
                'password' => 'SuperAdmin2025!',
            ]
        ];

        foreach ($superAdmins as $adminData) {
            // Check if user already exists
            $user = User::where('email', $adminData['email'])->first();
            
            if (!$user) {
                // Create new user
                $user = User::create([
                    'name' => $adminData['name'],
                    'email' => $adminData['email'],
                    'password' => Hash::make($adminData['password']),
                    'phone' => '081234567890',
                    'jenis_kelamin' => 'L',
                    'status' => true,
                    'email_verified_at' => now(),
                ]);
                
                $this->command->info("Created superadmin: {$adminData['email']}");
            } else {
                // Update existing user password
                $user->update([
                    'password' => Hash::make($adminData['password']),
                    'status' => true,
                ]);
                
                $this->command->info("Updated superadmin: {$adminData['email']}");
            }

            // Ensure user has superadmin role
            $hasAdminRole = UserRole::where('user_id', $user->id)
                ->whereIn('role_name', ['superadmin', 'admin'])
                ->exists();

            if (!$hasAdminRole) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_name' => 'admin', // Use 'admin' as per existing structure
                    'lembaga_id' => null,
                    'is_active' => true,
                ]);
                
                $this->command->info("Added admin role to: {$adminData['email']}");
            }
        }

        $this->command->info('✅ SuperAdmin seeder completed successfully!');
    }
}
