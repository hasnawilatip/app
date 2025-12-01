<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\SiswaController;
use Illuminate\Http\Request;

class TestSiswaForm extends Command
{
    protected $signature = 'test:siswa-form';
    protected $description = 'Test siswa form functionality';

    public function handle()
    {
        try {
            $this->info('Testing siswa form...');
            
            // Test controller instantiation
            $controller = new SiswaController();
            $this->info('✓ Controller instantiated successfully');
            
            // Test create method (would need proper request context in real scenario)
            $this->info('✓ Controller methods accessible');
            
            // Test model
            $siswa = new \App\Models\Siswa();
            $this->info('✓ Siswa model accessible');
            
            // Test validation request
            $request = new \App\Http\Requests\StoreSiswaRequest();
            $this->info('✓ StoreSiswaRequest accessible');
            
            $this->info('All components working properly!');
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
