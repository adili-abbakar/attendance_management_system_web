<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Models\InstitutionMembership;
use App\Models\User;

class InstitutionMembershipPolicy
{
    /**
     * Determine whether the user can view all memberships.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_super_user;
    }

    /**
     * Determine whether the user can view a membership.
     */
    public function view(User $user, InstitutionMembership $institutionMembership): bool
    {
        return $user->is_super_user && $user->status === AccountStatus::ACTIVE
            || $user->memberships()
            ->where('institution_id', $institutionMembership->institution_id)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Determine whether the user can create memberships.
     */
    public function create(User $user, int $institutionId): bool
    {
        return $user->is_super_user && $user->status === AccountStatus::ACTIVE
            || $user->memberships()
            ->where('institution_id', $institutionId)
            ->where('role', 'admin')
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Determine whether the user can update a membership.
     */
    public function update(User $user, InstitutionMembership $institutionMembership): bool
    {
        return $user->is_super_user && $user->status === AccountStatus::ACTIVE
            || $user->memberships()
            ->where('institution_id', $institutionMembership->institution_id)
            ->where('role', 'admin')
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Determine whether the user can delete a membership.
     */
    public function delete(User $user, InstitutionMembership $institutionMembership): bool
    {
        return $user->is_super_user && $user->status === AccountStatus::ACTIVE
            || $user->memberships()
            ->where('institution_id', $institutionMembership->institution_id)
            ->where('role', 'admin')
            ->where('status', 'active')
            ->exists();
    }
}
