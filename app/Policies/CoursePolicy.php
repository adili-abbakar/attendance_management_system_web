<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Course;
use App\Models\Institution;
use App\Models\User;

class CoursePolicy
{
    /**
     * Determine whether the user can view any courses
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
     * Determine whether the user can view a course.
     */
    public function view(User $user, Course $course): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($course);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can create courses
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
     * Determine whether the user can update a course.
     */
    public function update(User $user, Course $course): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($course);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can delete a course.
     */
    public function delete(User $user, Course $course): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($course);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can restore a course.
     */
    public function restore(User $user, Course $course): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($course);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can permanently delete a course.
     */
    public function forceDelete(User $user, Course $course): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Resolve the institution for a course through its
     * level, academic program, department, and faculty.
     */
    private function getInstitution(Course $course): ?Institution
    {
        $level = $course->level;

        if (!$level) {
            return null;
        }

        $academicProgram = $level->academicProgram;

        if (!$academicProgram) {
            return null;
        }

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
