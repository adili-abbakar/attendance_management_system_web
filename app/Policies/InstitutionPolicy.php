<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    /**
     * Determine whether the user can view any institutions.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_super_user
            && $user->status === AccountStatus::ACTIVE;
    }

    /**
     * Determine whether the user can view an institution.
     */
    public function view(User $user, Institution $institution): bool
    {
        if ($user->status !== AccountStatus::ACTIVE) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', InstitutionRole::ADMIN->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists()
            || $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', InstitutionRole::LECTURER->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Determine whether the user can create institutions.
     */
    public function create(User $user): bool
    {
        return $user->is_super_user
            && $user->status === AccountStatus::ACTIVE;
    }

    /**
     * Determine whether the user can update an institution.
     */
    public function update(User $user, Institution $institution): bool
    {
        if ($user->status !== AccountStatus::ACTIVE) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', InstitutionRole::ADMIN->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Determine whether the user can delete an institution.
     */
    public function delete(User $user, Institution $institution): bool
    {
        return $user->is_super_user
            && $user->status === AccountStatus::ACTIVE;
    }

    /**
     * Determine whether the user can manage institution members.
     */
    public function manageMembers(User $user, Institution $institution): bool
    {
        if ($user->status !== AccountStatus::ACTIVE) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', InstitutionRole::ADMIN->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Determine whether the user can permanently delete an institution.
     */
    public function forceDelete(User $user, Institution $institution): bool
    {
        return $user->is_super_user
            && $user->status === AccountStatus::ACTIVE;
    }
}
