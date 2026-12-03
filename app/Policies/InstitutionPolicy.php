<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_super_admin;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Institution $institution): bool
    {
        return $user->is_super_admin || $user->memberships()->where('institution_id', $institution->id)->where('status', 'active')->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->is_super_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Institution $institution): bool
    {
        return $user->is_super_admin || $user->memberships()->where('institution_id', $institution->id)->where('role', 'admin')->where('status', 'active')->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $user->is_super_admin;
    }

    /**
     * Determine whether the user can manage members of the institution.
     */
    public function manageMembers(User $user, Institution $institution): bool
    {
        return $user->is_super_admin || $user->memberships()->where('institution_id', $institution->id)->where('role', 'admin')->where('status', 'active')->exists();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user): bool
    {
        return $user->is_super_admin;
    }
}
