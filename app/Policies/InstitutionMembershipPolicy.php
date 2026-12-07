<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Institution;
use App\Models\InstitutionMembership;
use App\Models\User;

class InstitutionMembershipPolicy
{
    /**
     * Determine whether the user can view memberships
     * belonging to an institution.
     */
    public function viewAny(User $user, Institution $institution): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $this->isActiveInstitutionAdmin($user, $institution)
            || $this->hasActiveMembership($user, $institution);
    }

    /**
     * Determine whether the user can view a membership.
     */
    public function view(
        User $user,
        InstitutionMembership $institutionMembership
    ): bool {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $institutionMembership->institution;

        if ($institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        // Institution members cannot view Super User memberships.
        if ($institutionMembership->user->is_super_user) {
            return false;
        }

        return $this->hasActiveMembership($user, $institution);
    }

    /**
     * Determine whether the user can create memberships
     * within an institution.
     */
    public function create(User $user, Institution $institution): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can update a membership.
     */
    public function update(
        User $user,
        InstitutionMembership $institutionMembership
    ): bool {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $institutionMembership->institution;

        if ($institutionMembership->user->is_super_user) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can delete a membership.
     */
    public function delete(
        User $user,
        InstitutionMembership $institutionMembership
    ): bool {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $institutionMembership->institution;

        if ($institutionMembership->user->is_super_user) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can permanently delete a membership.
     */
    public function forceDelete(User $user, InstitutionMembership $institutionMembership): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Check whether the user has an active account.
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
     * Check whether the user is an active Institution Admin
     * in the specified active institution.
     */
    private function isActiveInstitutionAdmin(
        User $user,
        Institution $institution
    ): bool {
        return $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('role', InstitutionRole::ADMIN->value)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Check whether the user has any active membership
     * in the specified active institution.
     */
    private function hasActiveMembership(
        User $user,
        Institution $institution
    ): bool {
        return $institution->status === InstitutionStatus::ACTIVE
            && $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }
}
