<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Traits\HasMultipleRoles;
use App\Traits\HasLembaga;

// Import related models
use App\Models\Guru;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $avatar
 * @property string|null $jenis_kelamin
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $lembaga_id
 * @property bool $status
 * @property string|null $nohp
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $activeRoles
 * @property-read int|null $active_roles_count
 * @property mixed $is_active
 * @property-read mixed $lembaga_name
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $lembagaFromRoles
 * @property-read int|null $lembaga_from_roles_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $userRoles
 * @property-read int|null $user_roles_count
 * @property-read \App\Models\WaliMurid|null $waliMurid
 * @method static \Illuminate\Database\Eloquent\Builder|User byLembaga($lembagaId)
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User guru()
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User wali()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNohp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasMultipleRoles, HasLembaga;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'lembaga_id',
        'status',
        // Legacy fields
        'akses',
        'nohp',
        'nohp_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'tanggal_lahir' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Get the is_active attribute (alias for status)
     */
    public function getIsActiveAttribute()
    {
        return (bool) $this->status;
    }

    /**
     * Set the is_active attribute (alias for status)
     */
    public function setIsActiveAttribute($value)
    {
        $this->attributes['status'] = (bool) $value;
    }

    public function scopeWali($q)
    {
        return $q->whereHas('userRoles', function($query) {
            $query->where('role_name', 'wali_murid')
                  ->where('is_active', true);
        });
    }

    public function scopeGuru($q)
    {
        return $q->whereHas('userRoles', function($query) {
            $query->where('role_name', 'guru')
                  ->where('is_active', true);
        });
    }

    /**
     * Get the Siswa associated with the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'user_id', 'id');
    }

    /**
     * Get the WaliMurid associated with the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function waliMurid()
    {
        return $this->hasOne(WaliMurid::class, 'user_id', 'id');
    }

    /**
     * Get the Guru profile associated with the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function guruProfile()
    {
        return $this->hasOne(Guru::class, 'user_id', 'id');
    }

    /**
     * Helper method untuk mendapatkan lembaga dengan roles
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserLembaga()
    {
        return $this->getLembagaWithRoles();
    }

    /**
     * Helper method untuk mendapatkan accessible lembaga
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserAccessibleLembaga()
    {
        return $this->getAccessibleLembaga();
    }
}
