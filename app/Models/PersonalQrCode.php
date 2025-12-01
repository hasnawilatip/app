<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\PersonalQrCode
 *
 * @property int $id
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $qr_code
 * @property string $qr_data
 * @property string|null $qr_image
 * @property string $user_type
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $last_used
 * @property int $usage_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $is_expired
 * @property-read mixed $is_valid
 * @property-read mixed $remaining_hours
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode active()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode expired()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode valid()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereLastUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUsageCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUserType($value)
 * @mixin \Eloquent
 */
class PersonalQrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lembaga_id',
        'qr_code',
        'qr_data',
        'qr_image',
        'user_type',
        'is_active',
        'expires_at',
        'last_used',
        'usage_count'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_used' => 'datetime',
        'is_active' => 'boolean',
        'usage_count' => 'integer'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'user_reference_id')->where('user_type', 'guru');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'user_reference_id')->where('user_type', 'siswa');
    }

    public function staf()
    {
        return $this->belongsTo(Staf::class, 'user_reference_id')->where('user_type', 'staf');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        return $query->where('is_active', true)
                    ->where('expires_at', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType);
    }

    // Accessors
    public function getIsValidAttribute()
    {
        return $this->is_active && $this->expires_at->isFuture();
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at->isPast();
    }

    public function getRemainingHoursAttribute()
    {
        if ($this->is_expired) {
            return 0;
        }

        return now()->diffInHours($this->expires_at);
    }

    public function getUserTypeLabelAttribute()
    {
        return [
            'guru' => 'Guru',
            'siswa' => 'Siswa', 
            'staf' => 'Staf'
        ][$this->user_type] ?? ucwords($this->user_type);
    }

    // Methods
    public function getUserReference()
    {
        switch ($this->user_type) {
            case 'guru':
                return $this->guru;
            case 'siswa':
                return $this->siswa;
            case 'staf':
                return $this->staf;
            default:
                return null;
        }
    }

    public function extend($hours = 24)
    {
        $this->update([
            'expires_at' => $this->expires_at->addHours($hours)
        ]);
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }

    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    public function refresh()
    {
        $this->update([
            'expires_at' => now()->addDay(),
            'is_active' => true
        ]);
    }

    // Static methods
    public static function cleanupExpired()
    {
        return static::expired()
                    ->where('created_at', '<', now()->subDays(7))
                    ->delete();
    }

    public static function deactivateExpired()
    {
        return static::expired()
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
    }
    
    /**
     * Generate QR Code data with lembaga information for unified gate
     */
    public static function generateUnifiedQRData($user, $lembagaId, $expiresInHours = 24)
    {
        // Determine user type and reference
        $userType = 'siswa'; // default
        $userReferenceId = null;
        
        if ($user->hasRole('guru')) {
            $userType = 'guru';
            $userReferenceId = $user->guru->id ?? null;
        } elseif ($user->hasRole('siswa')) {
            $userType = 'siswa';
            $userReferenceId = $user->siswa->id ?? null;
        } elseif ($user->hasRole('staf')) {
            $userType = 'staf';
            $userReferenceId = $user->staf->id ?? null;
        }
        
        // Create QR data structure for unified gate
        $qrData = [
            'user_id' => $user->id,
            'lembaga_id' => $lembagaId,  // ⭐ INCLUDE LEMBAGA ID
            'user_type' => $userType,
            'user_reference_id' => $userReferenceId,
            'user_name' => $user->name,
            'generated_at' => now()->toISOString(),
            'expires_at' => now()->addHours($expiresInHours)->toISOString(),
            'version' => '2.0', // Version for unified gate compatibility
            'hash' => static::generateSecurityHash($user->id, $lembagaId, $userType)
        ];
        
        // Encrypt the QR data
        return \Illuminate\Support\Facades\Crypt::encrypt(json_encode($qrData));
    }
    
    /**
     * Generate security hash for QR validation
     */
    private static function generateSecurityHash($userId, $lembagaId, $userType)
    {
        $secretKey = config('app.key');
        $timestamp = now()->format('Y-m-d');
        
        return hash_hmac('sha256', $userId . '|' . $lembagaId . '|' . $userType . '|' . $timestamp, $secretKey);
    }
    
    /**
     * Create or update personal QR code for unified gate system
     */
    public static function createForUnifiedGate($user, $lembagaId)
    {
        // Deactivate existing QR codes for this user
        static::where('user_id', $user->id)
              ->where('is_active', true)
              ->update(['is_active' => false]);
        
        // Determine user type and reference
        $userType = 'siswa';
        $userReferenceId = null;
        
        if ($user->hasRole('guru')) {
            $userType = 'guru';
            $userReferenceId = $user->guru->id ?? null;
        } elseif ($user->hasRole('siswa')) {
            $userType = 'siswa';
            $userReferenceId = $user->siswa->id ?? null;
        } elseif ($user->hasRole('staf')) {
            $userType = 'staf';
            $userReferenceId = $user->staf->id ?? null;
        }
        
        // Generate QR data
        $qrCodeData = static::generateUnifiedQRData($user, $lembagaId);
        $qrCodeHash = hash('sha256', $qrCodeData);
        
        // Create new QR code record
        return static::create([
            'user_id' => $user->id,
            'user_type' => $userType,
            'user_reference_id' => $userReferenceId,
            'qr_code_hash' => $qrCodeHash,
            'qr_code_data' => $qrCodeData,
            'expires_at' => now()->addDay(),
            'is_active' => true
        ]);
    }
}
