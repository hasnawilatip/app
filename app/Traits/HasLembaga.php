<?php

namespace App\Traits;

use App\Models\Lembaga;
use App\Models\UserRole;

trait HasLembaga
{
    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Get lembaga dari user roles
     */
    public function lembagaFromRoles()
    {
        return $this->hasMany(UserRole::class)
            ->with('lembaga')
            ->where('is_active', true);
    }

    /**
     * Check if user belongs to specific lembaga
     */
    public function belongsToLembaga($lembagaId)
    {
        // Check direct lembaga_id
        if ($this->lembaga_id == $lembagaId) {
            return true;
        }

        // Check through user roles
        return $this->userRoles()
            ->where('lembaga_id', $lembagaId)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get accessible lembaga for user
     */
    public function getAccessibleLembaga()
    {
        // Super admin can access all lembaga
        if ($this->isSuperAdmin()) {
            return Lembaga::active()->get();
        }

        // Get lembaga through user roles
        $lembagaIds = $this->activeRoles()
            ->whereNotNull('lembaga_id')
            ->pluck('lembaga_id')
            ->unique();

        return Lembaga::active()->whereIn('id', $lembagaIds)->get();
    }

    /**
     * Get primary lembaga (first accessible lembaga)
     */
    public function getPrimaryLembaga()
    {
        $accessible = $this->getAccessibleLembaga();
        return $accessible->first();
    }

    /**
     * Scope users by lembaga
     */
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId)
            ->orWhereHas('userRoles', function($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId)->where('is_active', true);
            });
    }

    /**
     * Get lembaga name
     */
    public function getLembagaNameAttribute()
    {
        return $this->lembaga ? $this->lembaga->nama_lengkap : null;
    }
}
