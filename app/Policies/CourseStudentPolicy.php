<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\CourseStudent;
use App\Models\Institution;
use App\Models\User;

class CourseStudentPolicy
{
    /**
     * Determine whether the user can view any course enrolments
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
     * Determine whether the user can view a course enrolment.
     */
    public function view(User $user, CourseStudent $courseStudent): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseInstitution = $this->getCourseInstitution($courseStudent);
        $studentInstitution = $this->getStudentInstitution($courseStudent);

        if (!$courseInstitution || !$studentInstitution) {
            return false;
        }

        if ($courseInstitution->id !== $studentInstitution->id) {
            return false;
        }

        if ($courseInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $courseInstitution);
    }

    /**
     * Determine whether the user can create course enrolments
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
     * Determine whether the user can update a course enrolment.
     */
    public function update(User $user, CourseStudent $courseStudent): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseInstitution = $this->getCourseInstitution($courseStudent);
        $studentInstitution = $this->getStudentInstitution($courseStudent);

        if (!$courseInstitution || !$studentInstitution) {
            return false;
        }

        if ($courseInstitution->id !== $studentInstitution->id) {
            return false;
        }

        if ($courseInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseInstitution);
    }

    /**
     * Determine whether the user can delete a course enrolment.
     */
    public function delete(User $user, CourseStudent $courseStudent): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseInstitution = $this->getCourseInstitution($courseStudent);
        $studentInstitution = $this->getStudentInstitution($courseStudent);

        if (!$courseInstitution || !$studentInstitution) {
            return false;
        }

        if ($courseInstitution->id !== $studentInstitution->id) {
            return false;
        }

        if ($courseInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseInstitution);
    }

    /**
     * Determine whether the user can restore a course enrolment.
     */
    public function restore(User $user, CourseStudent $courseStudent): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseInstitution = $this->getCourseInstitution($courseStudent);
        $studentInstitution = $this->getStudentInstitution($courseStudent);

        if (!$courseInstitution || !$studentInstitution) {
            return false;
        }

        if ($courseInstitution->id !== $studentInstitution->id) {
            return false;
        }

        if ($courseInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseInstitution);
    }

    /**
     * Determine whether the user can permanently delete a course enrolment.
     */
    public function forceDelete(User $user, CourseStudent $courseStudent): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Resolve the institution for a course enrolment through its course.
     */
    private function getCourseInstitution(CourseStudent $courseStudent): ?Institution
    {
        $course = $courseStudent->course;

        if (!$course) {
            return null;
        }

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
     * Resolve the institution for a course enrolment through its student.
     */
    private function getStudentInstitution(CourseStudent $courseStudent): ?Institution
    {
        $student = $courseStudent->student;

        if (!$student) {
            return null;
        }

        $academicProgram = $student->academicProgram;

        if ($academicProgram) {
            $department = $academicProgram->department;

            if ($department) {
                $faculty = $department->faculty;

                if ($faculty) {
                    return $faculty->institution;
                }
            }
        }

        $admissionSession = $student->admissionSession;

        if ($admissionSession) {
            return $admissionSession->institution;
        }

        return null;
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
