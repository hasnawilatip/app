<?php

namespace App\Policies;

use App\Models\User;
use App\Models\AbsensiSession;
use App\Models\UserRole;
use Illuminate\Auth\Access\HandlesAuthorization;

class AbsensiSessionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->hasAdminLembagaAccess($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AbsensiSession $session): bool
    {
        return $this->hasLembagaAccess($user, $session->lembaga_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->hasAdminLembagaAccess($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AbsensiSession $session): bool
    {
        return $this->hasLembagaAccess($user, $session->lembaga_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AbsensiSession $session): bool
    {
        return $this->hasLembagaAccess($user, $session->lembaga_id);
    }

    /**
     * Check if user has admin lembaga access
     */
    private function hasAdminLembagaAccess(User $user): bool
    {
        // Check if user is super admin
        $superAdmin = UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin')
            ->where('is_active', true)
            ->exists();

        if ($superAdmin) {
            return true;
        }

        // Check if user has admin_lembaga role
        return UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin_lembaga')
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Check if user has access to specific lembaga
     */
    private function hasLembagaAccess(User $user, int $lembagaId): bool
    {
        // Check if user is super admin
        $superAdmin = UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin')
            ->where('is_active', true)
            ->exists();

        if ($superAdmin) {
            return true;
        }

        // Check if user has admin_lembaga role for this specific lembaga
        return UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin_lembaga')
            ->where('lembaga_id', $lembagaId)
            ->where('is_active', true)
            ->exists();
    }
}
