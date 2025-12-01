<?php

namespace App\Traits;

use App\Models\UserRole;

trait HasMultipleRoles
{
    /**
     * Get user roles
     */
    public function userRoles()
    {
        return $this->hasMany(UserRole::class);
    }

    /**
     * Get user roles (alias for userRoles)
     */
    public function roles()
    {
        return $this->hasMany(UserRole::class);
    }

    /**
     * Get active user roles
     */
    public function activeRoles()
    {
        return $this->hasMany(UserRole::class)->where('is_active', true);
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($roleName, $lembagaId = null)
    {
        $query = $this->activeRoles()->where('role_name', $roleName);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }
        
        return $query->exists();
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole($roles, $lembagaId = null)
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }

        $query = $this->activeRoles()->whereIn('role_name', $roles);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }
        
        return $query->exists();
    }

    /**
     * Assign role to user
     */
    public function assignRole($roleName, $lembagaId = null)
    {
        return UserRole::updateOrCreate([
            'user_id' => $this->id,
            'role_name' => $roleName,
            'lembaga_id' => $lembagaId
        ], [
            'is_active' => true
        ]);
    }

    /**
     * Remove role from user
     */
    public function removeRole($roleName, $lembagaId = null)
    {
        $query = $this->userRoles()->where('role_name', $roleName);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }
        
        return $query->delete();
    }

    /**
     * Get user roles for specific lembaga
     */
    public function getRolesForLembaga($lembagaId)
    {
        return $this->activeRoles()
            ->where('lembaga_id', $lembagaId)
            ->pluck('role_name')
            ->toArray();
    }

    /**
     * Get all active roles for user
     */
    public function getRoles()
    {
        return $this->activeRoles()
            ->pluck('role_name')
            ->toArray();
    }

    /**
     * Get all lembaga where user has roles
     */
    public function getLembagaWithRoles()
    {
        return $this->activeRoles()
            ->with('lembaga')
            ->get()
            ->pluck('lembaga')
            ->unique('id')
            ->filter();
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->hasRole('super_admin') || $this->hasRole('superadmin');
    }

    /**
     * Check if user is admin lembaga
     */
    public function isAdminLembaga($lembagaId = null)
    {
        return $this->hasRole('admin_lembaga', $lembagaId);
    }

    /**
     * Check if user is guru
     */
    public function isGuru($lembagaId = null)
    {
        return $this->hasRole('guru', $lembagaId);
    }

    /**
     * Check if user is wali murid
     */
    public function isWaliMurid($lembagaId = null)
    {
        return $this->hasRole('wali_murid', $lembagaId);
    }

    /**
     * Get primary role (for display purposes)
     */
    public function getPrimaryRole()
    {
        $roleHierarchy = ['super_admin', 'superadmin', 'admin', 'admin_lembaga', 'guru', 'wali_murid', 'siswa'];
        
        foreach ($roleHierarchy as $role) {
            if ($this->hasRole($role)) {
                return $role;
            }
        }
        
        return null;
    }

    /**
     * Get role display name
     */
    public function getRoleDisplayName($roleName = null)
    {
        $roleName = $roleName ?? $this->getPrimaryRole();
        
        $roleNames = [
            'super_admin' => 'Super Admin',
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'admin_lembaga' => 'Admin Lembaga',
            'guru' => 'Guru',
            'wali_murid' => 'Wali Murid',
            'siswa' => 'Siswa'
        ];
        
        return $roleNames[$roleName] ?? 'Unknown';
    }
}
