<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminLembagaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "🔍 Checking lembaga without admin...\n";

        // Get lembaga without admin
        $lembagaWithoutAdmin = DB::table('lembaga')
            ->leftJoin('user_roles', function($join) {
                $join->on('lembaga.id', '=', 'user_roles.lembaga_id')
                     ->where('user_roles.role_name', '=', 'admin_lembaga');
            })
            ->whereNull('user_roles.id')
            ->where('lembaga.status', 'aktif')
            ->select('lembaga.*')
            ->get();

        if ($lembagaWithoutAdmin->isEmpty()) {
            echo "✅ All lembaga already have admin\n";
            return;
        }

        echo "Found " . count($lembagaWithoutAdmin) . " lembaga without admin\n";

        foreach ($lembagaWithoutAdmin as $lembaga) {
            // Check if there's any user associated with this lembaga
            $existingUser = DB::table('users')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.lembaga_id', $lembaga->id)
                ->first();

            if ($existingUser) {
                // Upgrade existing user to admin_lembaga
                DB::table('user_roles')
                    ->where('user_id', $existingUser->id)
                    ->where('lembaga_id', $lembaga->id)
                    ->update([
                        'role_name' => 'admin_lembaga',
                        'updated_at' => now()
                    ]);

                echo "✅ Upgraded user {$existingUser->email} to admin for {$lembaga->nama}\n";
            } else {
                // Create new admin user for this lembaga
                $adminEmail = 'admin.' . strtolower(str_replace(' ', '', $lembaga->nama)) . '@' . str_replace(' ', '', strtolower($lembaga->nama)) . '.sch.id';
                
                // Ensure email is unique
                $counter = 1;
                $originalEmail = $adminEmail;
                while (DB::table('users')->where('email', $adminEmail)->exists()) {
                    $adminEmail = str_replace('@', $counter . '@', $originalEmail);
                    $counter++;
                }

                // Create user
                $userId = DB::table('users')->insertGetId([
                    'name' => 'Admin ' . $lembaga->nama,
                    'email' => $adminEmail,
                    'email_verified_at' => now(),
                    'password' => bcrypt('admin123'), // Default password
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Assign role
                DB::table('user_roles')->insert([
                    'user_id' => $userId,
                    'role_name' => 'admin_lembaga',
                    'lembaga_id' => $lembaga->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                echo "✅ Created admin user {$adminEmail} for {$lembaga->nama} (password: admin123)\n";
            }
        }

        echo "\n📋 SUMMARY:\n";
        echo "- Total lembaga processed: " . count($lembagaWithoutAdmin) . "\n";
        echo "- All lembaga now have admin users\n";
        echo "- Default password for new admin users: admin123\n";
        echo "- Please advise admins to change their passwords\n";
    }
}
