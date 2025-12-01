<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workflows = [
            [
                'name' => 'Payment Reminder Automation',
                'slug' => 'payment-reminder-automation',
                'description' => 'Automatically send payment reminders to students/parents when bills are due',
                'category' => 'financial',
                'entity_type' => 'App\Models\Tagihan',
                'triggers' => ['tagihan.created', 'tagihan.due_soon', 'payment.overdue'],
                'conditions' => [
                    ['field' => 'status', 'operator' => '=', 'value' => 'unpaid']
                ],
                'actions' => [
                    [
                        'type' => 'send_notification',
                        'config' => [
                            'type' => 'payment_reminder',
                            'title' => 'Reminder Pembayaran',
                            'message' => 'Anda memiliki tagihan yang akan jatuh tempo. Silakan lakukan pembayaran segera.',
                            'priority' => 'high',
                            'color' => 'warning',
                            'entity_relations' => ['siswa.wali']
                        ]
                    ],
                    [
                        'type' => 'log_event',
                        'message' => 'Payment reminder sent for tagihan {{entity.id}}'
                    ]
                ],
                'priority' => 10,
                'is_active' => true,
                'is_system' => true,
                'timeout_seconds' => 60,
            ],
            [
                'name' => 'Student Absence Alert',
                'slug' => 'student-absence-alert',
                'description' => 'Notify parents when student is absent',
                'category' => 'academic',
                'entity_type' => 'App\Models\Absensi',
                'triggers' => ['absensi.absent', 'absensi.alpha'],
                'conditions' => [
                    ['field' => 'status', 'operator' => 'in', 'value' => ['alpha', 'sakit', 'izin']]
                ],
                'actions' => [
                    [
                        'type' => 'send_notification',
                        'config' => [
                            'type' => 'student_absence',
                            'title' => 'Pemberitahuan Ketidakhadiran',
                            'message' => 'Anak Anda {{entity.siswa.nama}} tidak hadir di kelas hari ini.',
                            'priority' => 'high',
                            'color' => 'danger',
                            'entity_relations' => ['siswa.wali']
                        ]
                    ],
                    [
                        'type' => 'log_event',
                        'message' => 'Absence alert sent for student {{entity.siswa.nama}}'
                    ]
                ],
                'priority' => 20,
                'is_active' => true,
                'is_system' => true,
                'timeout_seconds' => 30,
            ],
            [
                'name' => 'New Student Registration Workflow',
                'slug' => 'new-student-registration',
                'description' => 'Complete workflow for new student registration process',
                'category' => 'administrative',
                'entity_type' => 'App\Models\Siswa',
                'triggers' => ['siswa.created', 'siswa.registered'],
                'actions' => [
                    [
                        'type' => 'send_notification',
                        'config' => [
                            'type' => 'welcome',
                            'title' => 'Selamat Datang!',
                            'message' => 'Pendaftaran siswa {{entity.nama}} telah berhasil. Selamat bergabung!',
                            'priority' => 'normal',
                            'color' => 'success',
                            'entity_relations' => ['wali']
                        ]
                    ],
                    [
                        'type' => 'send_notification',
                        'config' => [
                            'type' => 'admin_alert',
                            'title' => 'Siswa Baru Terdaftar',
                            'message' => 'Siswa baru {{entity.nama}} telah terdaftar dan memerlukan verifikasi.',
                            'priority' => 'normal',
                            'color' => 'info',
                            'roles' => ['admin', 'operator']
                        ]
                    ],
                    [
                        'type' => 'log_event',
                        'message' => 'New student {{entity.nama}} registered successfully'
                    ]
                ],
                'priority' => 30,
                'is_active' => true,
                'is_system' => true,
                'timeout_seconds' => 120,
            ],
            [
                'name' => 'Grade Published Notification',
                'slug' => 'grade-published-notification',
                'description' => 'Notify students and parents when grades are published',
                'category' => 'academic',
                'entity_type' => 'App\Models\Nilai',
                'triggers' => ['nilai.published', 'rapor.published'],
                'actions' => [
                    [
                        'type' => 'send_notification',
                        'config' => [
                            'type' => 'grade_published',
                            'title' => 'Nilai Telah Dipublikasi',
                            'message' => 'Nilai untuk {{entity.mata_pelajaran}} telah tersedia. Silakan cek di sistem.',
                            'priority' => 'normal',
                            'color' => 'info',
                            'entity_relations' => ['siswa.wali', 'siswa']
                        ]
                    ],
                    [
                        'type' => 'log_event',
                        'message' => 'Grade published notification sent for {{entity.mata_pelajaran}}'
                    ]
                ],
                'priority' => 15,
                'is_active' => true,
                'is_system' => true,
                'timeout_seconds' => 60,
            ],
            [
                'name' => 'Late Payment Escalation',
                'slug' => 'late-payment-escalation',
                'description' => 'Escalate late payments with increasing urgency',
                'category' => 'financial',
                'entity_type' => 'App\Models\Tagihan',
                'triggers' => ['payment.late_7_days', 'payment.late_14_days', 'payment.late_30_days'],
                'conditions' => [
                    ['field' => 'status', 'operator' => '=', 'value' => 'unpaid'],
                    ['field' => 'tanggal_jatuh_tempo', 'operator' => '<', 'value' => '{{date}}']
                ],
                'actions' => [
                    [
                        'type' => 'conditional',
                        'condition' => ['field' => 'days_overdue', 'operator' => '>', 'value' => 30],
                        'then' => [
                            [
                                'type' => 'send_notification',
                                'config' => [
                                    'type' => 'payment_urgent',
                                    'title' => 'URGENT: Pembayaran Terlambat',
                                    'message' => 'Pembayaran Anda telah terlambat lebih dari 30 hari. Mohon segera menghubungi administrasi.',
                                    'priority' => 'urgent',
                                    'color' => 'danger',
                                    'entity_relations' => ['siswa.wali']
                                ]
                            ]
                        ],
                        'else' => [
                            [
                                'type' => 'send_notification',
                                'config' => [
                                    'type' => 'payment_late',
                                    'title' => 'Pembayaran Terlambat',
                                    'message' => 'Pembayaran Anda telah melewati batas waktu. Silakan lakukan pembayaran segera.',
                                    'priority' => 'high',
                                    'color' => 'warning',
                                    'entity_relations' => ['siswa.wali']
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'log_event',
                        'message' => 'Late payment escalation triggered for tagihan {{entity.id}}'
                    ]
                ],
                'priority' => 25,
                'is_active' => true,
                'is_system' => true,
                'timeout_seconds' => 90,
            ],
        ];

        foreach ($workflows as $workflowData) {
            \App\Models\Workflow::create($workflowData);
        }
    }
}
