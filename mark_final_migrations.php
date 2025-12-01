<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== MARKING FINAL MIGRATIONS AS RAN ===\n\n";

$remainingMigrations = [
    '2025_08_18_000018_create_migrations_table',
    '2025_08_18_000023_create_personal_access_tokens_table', 
    '2025_08_18_205226_add_nisn_to_buku_induk_table'
];

try {
    $currentBatch = \DB::table('migrations')->max('batch') + 1;
    
    foreach ($remainingMigrations as $migration) {
        // Check if migration is already recorded
        $exists = \DB::table('migrations')->where('migration', $migration)->exists();
        
        if (!$exists) {
            \DB::table('migrations')->insert([
                'migration' => $migration,
                'batch' => $currentBatch
            ]);
            echo "✅ Marked as ran: {$migration}\n";
        } else {
            echo "⏭️  Already ran: {$migration}\n";
        }
    }
    
    echo "\n=== FINAL STATUS ===\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
