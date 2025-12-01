<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    DB::statement('DROP TABLE IF EXISTS mutasi_keluar');
    echo 'mutasi_keluar table dropped successfully' . PHP_EOL;
} catch(Exception $e) {
    echo 'Error dropping table: ' . $e->getMessage() . PHP_EOL;
}
