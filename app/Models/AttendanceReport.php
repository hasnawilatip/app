<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\AttendanceReport
 *
 * @property-read \App\Models\User|null $generator
 * @property-read mixed $date_range
 * @property-read mixed $file_url
 * @property-read mixed $report_type_label
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byType($reportType)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport recent($days = 30)
 * @mixin \Eloquent
 */
class AttendanceReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'report_type',
        'user_type',
        'tanggal_mulai',
        'tanggal_selesai',
        'summary_data',
        'file_path',
        'generated_by'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'summary_data' => 'array'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    // Scopes
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    public function scopeByType($query, $reportType)
    {
        return $query->where('report_type', $reportType);
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Helper methods
    public function getReportTypeLabelAttribute()
    {
        return match($this->report_type) {
            'daily' => 'Harian',
            'weekly' => 'Mingguan',
            'monthly' => 'Bulanan',
            'custom' => 'Kustom',
            default => 'Unknown'
        };
    }

    public function getUserTypeLabelAttribute()
    {
        return match($this->user_type) {
            'siswa' => 'Siswa',
            'guru' => 'Guru',
            'staf' => 'Staf',
            'all' => 'Semua',
            default => 'Unknown'
        };
    }

    public function getDateRangeAttribute()
    {
        return $this->tanggal_mulai->format('d/m/Y') . ' - ' . $this->tanggal_selesai->format('d/m/Y');
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    public function hasFile()
    {
        return !empty($this->file_path) && file_exists(storage_path('app/public/' . $this->file_path));
    }

    public function getFileSize()
    {
        if ($this->hasFile()) {
            return filesize(storage_path('app/public/' . $this->file_path));
        }
        return 0;
    }

    public function getFormattedFileSize()
    {
        $bytes = $this->getFileSize();
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Static methods for report generation
    public static function generateDailyReport($lembagaId, $date, $userType = 'all', $generatedBy)
    {
        $startDate = Carbon::parse($date)->startOfDay();
        $endDate = Carbon::parse($date)->endOfDay();

        $data = self::collectAttendanceData($lembagaId, $startDate, $endDate, $userType);
        
        return self::create([
            'lembaga_id' => $lembagaId,
            'report_type' => 'daily',
            'user_type' => $userType,
            'tanggal_mulai' => $startDate->toDateString(),
            'tanggal_selesai' => $endDate->toDateString(),
            'summary_data' => $data,
            'generated_by' => $generatedBy
        ]);
    }

    public static function generateWeeklyReport($lembagaId, $weekStart, $userType = 'all', $generatedBy)
    {
        $startDate = Carbon::parse($weekStart)->startOfWeek();
        $endDate = Carbon::parse($weekStart)->endOfWeek();

        $data = self::collectAttendanceData($lembagaId, $startDate, $endDate, $userType);
        
        return self::create([
            'lembaga_id' => $lembagaId,
            'report_type' => 'weekly',
            'user_type' => $userType,
            'tanggal_mulai' => $startDate->toDateString(),
            'tanggal_selesai' => $endDate->toDateString(),
            'summary_data' => $data,
            'generated_by' => $generatedBy
        ]);
    }

    public static function generateMonthlyReport($lembagaId, $month, $year, $userType = 'all', $generatedBy)
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $data = self::collectAttendanceData($lembagaId, $startDate, $endDate, $userType);
        
        return self::create([
            'lembaga_id' => $lembagaId,
            'report_type' => 'monthly',
            'user_type' => $userType,
            'tanggal_mulai' => $startDate->toDateString(),
            'tanggal_selesai' => $endDate->toDateString(),
            'summary_data' => $data,
            'generated_by' => $generatedBy
        ]);
    }

    public static function generateCustomReport($lembagaId, $startDate, $endDate, $userType = 'all', $generatedBy)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $data = self::collectAttendanceData($lembagaId, $start, $end, $userType);
        
        return self::create([
            'lembaga_id' => $lembagaId,
            'report_type' => 'custom',
            'user_type' => $userType,
            'tanggal_mulai' => $start->toDateString(),
            'tanggal_selesai' => $end->toDateString(),
            'summary_data' => $data,
            'generated_by' => $generatedBy
        ]);
    }

    private static function collectAttendanceData($lembagaId, $startDate, $endDate, $userType)
    {
        $sessionsQuery = QrAttendanceSession::byLembaga($lembagaId)
                                           ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()]);

        if ($userType !== 'all') {
            $sessionsQuery->byUserType($userType);
        }

        $sessions = $sessionsQuery->get();
        
        $recordsQuery = QrAttendanceRecord::whereIn('session_id', $sessions->pluck('id'))
                                         ->whereBetween('scan_time', [$startDate, $endDate]);

        if ($userType !== 'all') {
            $recordsQuery->where('user_type', $userType);
        }

        $records = $recordsQuery->get();

        // Calculate summary statistics
        $totalSessions = $sessions->count();
        $totalRecords = $records->count();
        $totalHadir = $records->where('status', 'hadir')->count();
        $totalTerlambat = $records->where('status', 'terlambat')->count();
        $totalIzin = $records->where('status', 'izin')->count();
        $totalSakit = $records->where('status', 'sakit')->count();
        $totalAlpha = $records->where('status', 'alpha')->count();

        return [
            'period' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString(),
                'days' => $startDate->diffInDays($endDate) + 1
            ],
            'sessions' => [
                'total' => $totalSessions,
                'by_type' => $sessions->groupBy('session_type')->map->count(),
                'by_user_type' => $sessions->groupBy('user_type')->map->count()
            ],
            'attendance' => [
                'total_records' => $totalRecords,
                'hadir' => $totalHadir,
                'terlambat' => $totalTerlambat,
                'izin' => $totalIzin,
                'sakit' => $totalSakit,
                'alpha' => $totalAlpha,
                'persentase_kehadiran' => $totalRecords > 0 ? round(($totalHadir + $totalTerlambat) / $totalRecords * 100, 2) : 0
            ],
            'daily_breakdown' => self::getDailyBreakdown($records, $startDate, $endDate),
            'user_type_breakdown' => self::getUserTypeBreakdown($records),
            'generated_at' => now()->toDateTimeString()
        ];
    }

    private static function getDailyBreakdown($records, $startDate, $endDate)
    {
        $dailyData = [];
        $current = $startDate->copy();
        
        while ($current->lte($endDate)) {
            $dayRecords = $records->filter(function ($record) use ($current) {
                return $record->scan_time->isSameDay($current);
            });
            
            $dailyData[$current->toDateString()] = [
                'total' => $dayRecords->count(),
                'hadir' => $dayRecords->where('status', 'hadir')->count(),
                'terlambat' => $dayRecords->where('status', 'terlambat')->count(),
                'izin' => $dayRecords->where('status', 'izin')->count(),
                'sakit' => $dayRecords->where('status', 'sakit')->count(),
                'alpha' => $dayRecords->where('status', 'alpha')->count()
            ];
            
            $current->addDay();
        }
        
        return $dailyData;
    }

    private static function getUserTypeBreakdown($records)
    {
        return $records->groupBy('user_type')->map(function ($typeRecords) {
            return [
                'total' => $typeRecords->count(),
                'hadir' => $typeRecords->where('status', 'hadir')->count(),
                'terlambat' => $typeRecords->where('status', 'terlambat')->count(),
                'izin' => $typeRecords->where('status', 'izin')->count(),
                'sakit' => $typeRecords->where('status', 'sakit')->count(),
                'alpha' => $typeRecords->where('status', 'alpha')->count()
            ];
        })->toArray();
    }
}
