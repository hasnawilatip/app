<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\QrAttendanceSettings
 *
 * @property-read mixed $typed_value
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings byKey($key)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings query()
 * @mixin \Eloquent
 */
class QrAttendanceSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'key',
        'value',
        'type',
        'description'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // Scopes
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('key', $key);
    }

    // Helper methods
    public function getTypedValueAttribute()
    {
        return match($this->type) {
            'integer' => (int) $this->value,
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($this->value, true),
            default => $this->value
        };
    }

    public static function getValue($lembagaId, $key, $default = null)
    {
        $setting = self::where('lembaga_id', $lembagaId)
                       ->where('key', $key)
                       ->first();

        return $setting ? $setting->typed_value : $default;
    }

    public static function setValue($lembagaId, $key, $value, $type = 'string', $description = null)
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value);
            $type = 'json';
        } elseif (is_bool($value)) {
            $value = $value ? '1' : '0';
            $type = 'boolean';
        } elseif (is_numeric($value)) {
            $type = 'integer';
        }

        return self::updateOrCreate(
            ['lembaga_id' => $lembagaId, 'key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'description' => $description
            ]
        );
    }

    public static function getDefaultSettings()
    {
        return [
            'auto_close_sessions' => [
                'value' => true,
                'type' => 'boolean',
                'description' => 'Otomatis menutup sesi absensi setelah jam selesai'
            ],
            'default_radius_meter' => [
                'value' => 50,
                'type' => 'integer', 
                'description' => 'Radius default untuk validasi lokasi (meter)'
            ],
            'late_tolerance_minutes' => [
                'value' => 15,
                'type' => 'integer',
                'description' => 'Toleransi keterlambatan dalam menit'
            ],
            'enable_location_validation' => [
                'value' => true,
                'type' => 'boolean',
                'description' => 'Aktifkan validasi lokasi untuk absensi'
            ],
            'enable_notifications' => [
                'value' => true,
                'type' => 'boolean',
                'description' => 'Aktifkan notifikasi absensi'
            ],
            'notification_channels' => [
                'value' => ['system', 'email'],
                'type' => 'json',
                'description' => 'Channel notifikasi yang aktif'
            ],
            'working_days' => [
                'value' => [1, 2, 3, 4, 5, 6], // Monday to Saturday
                'type' => 'json',
                'description' => 'Hari kerja (1=Senin, 7=Minggu)'
            ],
            'default_session_duration' => [
                'value' => 480, // 8 hours in minutes
                'type' => 'integer',
                'description' => 'Durasi sesi default dalam menit'
            ]
        ];
    }

    public static function initializeDefaultSettings($lembagaId)
    {
        $defaults = self::getDefaultSettings();
        
        foreach ($defaults as $key => $config) {
            self::setValue(
                $lembagaId, 
                $key, 
                $config['value'], 
                $config['type'], 
                $config['description']
            );
        }
    }
}
