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
        return $this->isActiveSuperUser($user);
    }

    /**
     * Determine whether the user can view an institution.
     */
    public function view(User $user, Institution $institution): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        if ($institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole(
            $user,
            $institution,
            InstitutionRole::ADMIN
        ) || $this->hasActiveInstitutionRole(
            $user,
            $institution,
            InstitutionRole::LECTURER
        );
    }

    /**
     * Determine whether the user can create institutions.
     */
    public function create(User $user): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Determine whether the user can update an institution.
     */
    public function update(User $user, Institution $institution): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $institution->status === InstitutionStatus::ACTIVE
            && $this->hasActiveInstitutionRole(
                $user,
                $institution,
                InstitutionRole::ADMIN
            );
    }

    /**
     * Determine whether the user can delete an institution.
     */
    public function delete(User $user, Institution $institution): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Determine whether the user can manage institution members.
     */
    public function manageMembers(User $user, Institution $institution): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $institution->status === InstitutionStatus::ACTIVE
            && $this->hasActiveInstitutionRole(
                $user,
                $institution,
                InstitutionRole::ADMIN
            );
    }

    /**
     * Determine whether the user can permanently delete an institution.
     */
    public function forceDelete(User $user, Institution $institution): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Check whether the user's account is active.
     */
    private function isActiveUser(User $user): bool
    {
        return $user->status === AccountStatus::ACTIVE;
    }

    /**
     * Check whether the user is an active Super User.
     */
    private function isActiveSuperUser(User $user): bool
    {
        return $user->is_super_user && $this->isActiveUser($user);
    }

    /**
     * Check whether the user has an active role in an institution.
     */
    private function hasActiveInstitutionRole(
        User $user,
        Institution $institution,
        InstitutionRole $role
    ): bool {
        return $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', $role->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }
}
