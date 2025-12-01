<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Academic Settings
    |--------------------------------------------------------------------------
    |
    | These settings control academic-related functionality
    |
    */

    // Class management
    'max_students_per_class' => env('ACADEMIC_MAX_STUDENTS_PER_CLASS', 30),
    'default_jam_per_minggu' => env('ACADEMIC_DEFAULT_JAM_PER_MINGGU', 2),
    'max_jam_per_hari' => env('ACADEMIC_MAX_JAM_PER_HARI', 8),
    'min_jam_per_minggu' => env('ACADEMIC_MIN_JAM_PER_MINGGU', 1),
    'max_jam_per_minggu' => env('ACADEMIC_MAX_JAM_PER_MINGGU', 10),

    // Academic year
    'tahun_ajaran_default' => env('ACADEMIC_TAHUN_AJARAN_DEFAULT', '2024/2025'),
    'semester_default' => env('ACADEMIC_SEMESTER_DEFAULT', 'ganjil'),

    // Kurikulum
    'kurikulum_active' => env('ACADEMIC_KURIKULUM_ACTIVE', 'K13'),
    'kurikulum_options' => ['KTSP', 'K13', 'Merdeka'],

    // Penilaian
    'kkm_default' => env('ACADEMIC_KKM_DEFAULT', 75),
    'max_absensi_persentase' => env('ACADEMIC_MAX_ABSENSI_PERSENTASE', 25),

    // Rapor settings
    'rapor_format' => env('ACADEMIC_RAPOR_FORMAT', 'standard'),
    'rapor_template' => env('ACADEMIC_RAPOR_TEMPLATE', 'default'),

];
