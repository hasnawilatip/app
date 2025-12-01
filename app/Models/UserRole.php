<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\UserRole
 *
 * @property int $id
 * @property int $user_id
 * @property string $role_name
 * @property int|null $lembaga_id
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole active()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole lembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole role($roleName)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereUserId($value)
 * @mixin \Eloquent
 */
class UserRole extends Model
{
    use HasFactory;

    protected $table = 'user_roles';

    protected $fillable = [
        'user_id',
        'role_name',
        'lembaga_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Scope untuk role aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope berdasarkan role
     */
    public function scopeRole($query, $roleName)
    {
        return $query->where('role_name', $roleName);
    }

    /**
     * Scope berdasarkan lembaga
     */
    public function scopeLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    /**
     * Check if user has specific role
     */
    public static function hasRole($userId, $roleName, $lembagaId = null)
    {
        $query = static::where('user_id', $userId)
                      ->where('role_name', $roleName)
                      ->where('is_active', true);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }
        
        return $query->exists();
    }

    /**
     * Get user roles for specific lembaga
     */
    public static function getUserRolesForLembaga($userId, $lembagaId)
    {
        return static::where('user_id', $userId)
                    ->where('lembaga_id', $lembagaId)
                    ->where('is_active', true)
                    ->pluck('role_name')
                    ->toArray();
    }
}
