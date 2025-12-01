<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DashboardWidget;

class DashboardWidgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main dashboard widgets
        DashboardWidget::create([
            'widget_type' => 'stat',
            'title' => 'Total Siswa',
            'description' => 'Jumlah seluruh siswa aktif',
            'config' => json_encode(['icon' => 'users', 'color' => 'primary']),
            'data_source' => json_encode(['model' => 'Siswa', 'method' => 'countActive']),
            'display_options' => json_encode(['size' => 'md']),
            'dashboard_type' => 'main',
            'position_x' => 0,
            'position_y' => 0,
            'width' => 4,
            'height' => 3,
            'order_index' => 1,
            'is_active' => true,
            'is_default' => true,
            'is_customizable' => false,
            'cache_duration' => 300,
        ]);

        DashboardWidget::create([
            'widget_type' => 'stat',
            'title' => 'Total Guru',
            'description' => 'Jumlah seluruh guru aktif',
            'config' => json_encode(['icon' => 'chalkboard-teacher', 'color' => 'success']),
            'data_source' => json_encode(['model' => 'Guru', 'method' => 'countActive']),
            'display_options' => json_encode(['size' => 'md']),
            'dashboard_type' => 'main',
            'position_x' => 4,
            'position_y' => 0,
            'width' => 4,
            'height' => 3,
            'order_index' => 2,
            'is_active' => true,
            'is_default' => true,
            'is_customizable' => false,
            'cache_duration' => 300,
        ]);

        DashboardWidget::create([
            'widget_type' => 'chart',
            'title' => 'Statistik Kehadiran Siswa',
            'description' => 'Grafik kehadiran siswa 30 hari terakhir',
            'config' => json_encode(['type' => 'line', 'color' => 'info']),
            'data_source' => json_encode(['model' => 'Absensi', 'method' => 'getAttendanceStats', 'days' => 30]),
            'display_options' => json_encode(['size' => 'lg']),
            'dashboard_type' => 'main',
            'position_x' => 0,
            'position_y' => 3,
            'width' => 8,
            'height' => 4,
            'order_index' => 3,
            'is_active' => true,
            'is_default' => true,
            'is_customizable' => true,
            'cache_duration' => 600,
        ]);

        DashboardWidget::create([
            'widget_type' => 'list',
            'title' => 'Berita Terbaru',
            'description' => 'Daftar berita dan pengumuman terbaru',
            'config' => json_encode(['icon' => 'newspaper', 'color' => 'warning']),
            'data_source' => json_encode(['model' => 'Berita', 'method' => 'getLatest', 'limit' => 5]),
            'display_options' => json_encode(['size' => 'md']),
            'dashboard_type' => 'main',
            'position_x' => 8,
            'position_y' => 0,
            'width' => 4,
            'height' => 7,
            'order_index' => 4,
            'is_active' => true,
            'is_default' => true,
            'is_customizable' => true,
            'cache_duration' => 600,
        ]);
    }
}
