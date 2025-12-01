<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Configuration;

class ConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Creating default configurations...');

        // Clear existing configurations
        Configuration::truncate();

        // Global Academic Configurations
        $this->createAcademicConfigurations();
        
        // Global Financial Configurations
        $this->createFinancialConfigurations();
        
        // Global System Configurations
        $this->createSystemConfigurations();
        
        // Global Notification Configurations
        $this->createNotificationConfigurations();

        $this->command->info('Default configurations created successfully!');
    }

    private function createAcademicConfigurations()
    {
        $this->command->info('Creating academic configurations...');

        $academicConfigs = [
            [
                'key' => 'max_students_per_class',
                'value' => 30,
                'type' => 'integer',
                'description' => 'Maksimal jumlah siswa per kelas',
                'category' => 'academic',
                'is_public' => true
            ],
            [
                'key' => 'min_students_per_class',
                'value' => 10,
                'type' => 'integer',
                'description' => 'Minimal jumlah siswa per kelas',
                'category' => 'academic',
                'is_public' => true
            ],
            [
                'key' => 'default_jam_per_minggu',
                'value' => 2,
                'type' => 'integer',
                'description' => 'Default jam per minggu untuk mata pelajaran baru',
                'category' => 'academic',
                'is_public' => false
            ],
            [
                'key' => 'max_jam_per_hari',
                'value' => 8,
                'type' => 'integer',
                'description' => 'Maksimal jam pelajaran per hari',
                'category' => 'academic',
                'is_public' => true
            ],
            [
                'key' => 'semester_system',
                'value' => 'semester',
                'type' => 'string',
                'description' => 'Sistem semester: semester atau caturwulan',
                'category' => 'academic',
                'is_public' => true
            ],
            [
                'key' => 'auto_generate_kelas',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Otomatis generate kelas untuk tahun ajaran baru',
                'category' => 'academic',
                'is_public' => false
            ],
            [
                'key' => 'kurikulum_template',
                'value' => json_encode([
                    'MI' => ['default_jam' => 30, 'max_mapel' => 12],
                    'MTS' => ['default_jam' => 32, 'max_mapel' => 14],
                    'MA' => ['default_jam' => 35, 'max_mapel' => 16]
                ]),
                'type' => 'json',
                'description' => 'Template kurikulum default per jenjang',
                'category' => 'academic',
                'is_public' => false
            ]
        ];

        foreach ($academicConfigs as $config) {
            Configuration::create($config);
        }
    }

    private function createFinancialConfigurations()
    {
        $this->command->info('Creating financial configurations...');

        $financialConfigs = [
            [
                'key' => 'currency',
                'value' => 'IDR',
                'type' => 'string',
                'description' => 'Mata uang yang digunakan',
                'category' => 'financial',
                'is_public' => true
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'Rp',
                'type' => 'string',
                'description' => 'Simbol mata uang',
                'category' => 'financial',
                'is_public' => true
            ],
            [
                'key' => 'late_payment_penalty',
                'value' => 5,
                'type' => 'integer',
                'description' => 'Denda keterlambatan pembayaran (%)',
                'category' => 'financial',
                'is_public' => true
            ],
            [
                'key' => 'payment_due_days',
                'value' => 30,
                'type' => 'integer',
                'description' => 'Jatuh tempo pembayaran (hari)',
                'category' => 'financial',
                'is_public' => true
            ],
            [
                'key' => 'auto_generate_invoice',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Otomatis generate invoice untuk siswa baru',
                'category' => 'financial',
                'is_public' => false
            ],
            [
                'key' => 'payment_methods',
                'value' => json_encode(['cash', 'bank_transfer', 'online']),
                'type' => 'json',
                'description' => 'Metode pembayaran yang tersedia',
                'category' => 'financial',
                'is_public' => true
            ]
        ];

        foreach ($financialConfigs as $config) {
            Configuration::create($config);
        }
    }

    private function createSystemConfigurations()
    {
        $this->command->info('Creating system configurations...');

        $systemConfigs = [
            [
                'key' => 'app_name',
                'value' => 'Sistem Manajemen Yayasan',
                'type' => 'string',
                'description' => 'Nama aplikasi',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'app_version',
                'value' => '1.0.0',
                'type' => 'string',
                'description' => 'Versi aplikasi',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'string',
                'description' => 'Timezone default',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'date_format',
                'value' => 'd/m/Y',
                'type' => 'string',
                'description' => 'Format tanggal default',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'string',
                'description' => 'Format waktu default',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'pagination_size',
                'value' => 20,
                'type' => 'integer',
                'description' => 'Jumlah item per halaman',
                'category' => 'system',
                'is_public' => true
            ],
            [
                'key' => 'cache_enabled',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Enable caching system',
                'category' => 'system',
                'is_public' => false
            ],
            [
                'key' => 'maintenance_mode',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Mode maintenance',
                'category' => 'system',
                'is_public' => false
            ]
        ];

        foreach ($systemConfigs as $config) {
            Configuration::create($config);
        }
    }

    private function createNotificationConfigurations()
    {
        $this->command->info('Creating notification configurations...');

        $notificationConfigs = [
            [
                'key' => 'email_notifications',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Enable notifikasi email',
                'category' => 'notification',
                'is_public' => true
            ],
            [
                'key' => 'sms_notifications',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable notifikasi SMS',
                'category' => 'notification',
                'is_public' => true
            ],
            [
                'key' => 'whatsapp_notifications',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable notifikasi WhatsApp',
                'category' => 'notification',
                'is_public' => true
            ],
            [
                'key' => 'notification_frequency',
                'value' => 'daily',
                'type' => 'string',
                'description' => 'Frekuensi notifikasi: daily, weekly, monthly',
                'category' => 'notification',
                'is_public' => true
            ],
            [
                'key' => 'payment_reminder_days',
                'value' => json_encode([7, 3, 1]),
                'type' => 'json',
                'description' => 'Hari reminder pembayaran sebelum jatuh tempo',
                'category' => 'notification',
                'is_public' => false
            ]
        ];

        foreach ($notificationConfigs as $config) {
            Configuration::create($config);
        }
    }
}
