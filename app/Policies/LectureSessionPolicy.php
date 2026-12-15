<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Institution;
use App\Models\LectureSession;
use App\Models\User;

class LectureSessionPolicy
{
    /**
     * Determine whether the user can view any lecture sessions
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
     * Determine whether the user can view a lecture session.
     */
    public function view(User $user, LectureSession $lectureSession): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($lectureSession);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can create lecture sessions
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
     * Determine whether the user can update a lecture session.
     */
    public function update(User $user, LectureSession $lectureSession): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($lectureSession);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        if ($this->isActiveInstitutionAdmin($user, $institution)) {
            return true;
        }

        // Lecturers may update lecture sessions assigned to their
        // active institution membership.
        $membership = $lectureSession->institutionMembership;

        if (!$membership || $membership->user_id !== $user->id) {
            return false;
        }

        if ($membership->status !== MembershipStatus::ACTIVE->value) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can delete a lecture session.
     */
    public function delete(User $user, LectureSession $lectureSession): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($lectureSession);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can restore a lecture session.
     */
    public function restore(User $user, LectureSession $lectureSession): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $institution = $this->getInstitution($lectureSession);

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $institution);
    }

    /**
     * Determine whether the user can permanently delete a lecture session.
     */
    public function forceDelete(User $user, LectureSession $lectureSession): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Determine whether the user can manage attendance for a lecture session.
     * Lecturers may manage attendance only for lecture sessions assigned
     * to their active institution membership.
     */
    public function manageAttendance(User $user, LectureSession $lectureSession): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $membership = $lectureSession->institutionMembership;

        if (!$membership) {
            return false;
        }

        if ($membership->user_id !== $user->id) {
            return false;
        }

        if ($membership->status !== MembershipStatus::ACTIVE->value) {
            return false;
        }

        $institution = $membership->institution;

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Resolve the institution for a lecture session through its
     * course, semester, and institution membership (all must agree).
     */
    private function getInstitution(LectureSession $lectureSession): ?Institution
    {
        $course = $lectureSession->course;
        $semester = $lectureSession->semester;
        $membership = $lectureSession->institutionMembership;

        if (!$course || !$semester || !$membership) {
            return null;
        }

        $level = $course->level;
        $academicSession = $semester->academicSession;

        if (!$level || !$academicSession) {
            return null;
        }

        $academicProgram = $level->academicProgram;
        $courseInstitution = $academicSession->institution;
        $membershipInstitution = $membership->institution;

        if (!$academicProgram || !$courseInstitution || !$membershipInstitution) {
            return null;
        }

        $department = $academicProgram->department;
        $programInstitution = $department
            ? $department->faculty?->institution
            : null;

        if (!$programInstitution || !$courseInstitution || !$membershipInstitution) {
            return null;
        }

        if ($programInstitution->id !== $courseInstitution->id
            || $programInstitution->id !== $membershipInstitution->id) {
            return null;
        }

        return $courseInstitution;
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
