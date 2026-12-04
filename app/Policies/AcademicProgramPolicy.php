<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\AcademicProgram;
use App\Models\Institution;
use App\Models\User;

class AcademicProgramPolicy
{
    /**
     * Determine whether the user can view any academic programs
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

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can view an academic program.
     */
    public function view(User $user, AcademicProgram $academicProgram): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($academicProgram);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can create academic programs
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

        return $institution->status === InstitutionStatus::ACTIVE
            && $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can update an academic program.
     */
    public function update(User $user, AcademicProgram $academicProgram): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($academicProgram);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can delete an academic program.
     */
    public function delete(User $user, AcademicProgram $academicProgram): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($academicProgram);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can restore an academic program.
     */
    public function restore(User $user, AcademicProgram $academicProgram): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($academicProgram);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can permanently delete an academic program.
     */
    public function forceDelete(User $user, AcademicProgram $academicProgram): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Resolve the institution for an academic program through its
     * department and faculty.
     */
    private function getInstitution(AcademicProgram $academicProgram): ?Institution
    {
        $department = $academicProgram->department;

        if (!$department) {
            return null;
        }

        $faculty = $department->faculty;

        if (!$faculty) {
            return null;
        }

        return $faculty->institution;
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
     * Check whether the user has any active role
     * in the specified active institution.
     */
    private function hasActiveInstitutionRole(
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
