<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\AttendanceRecord;
use App\Models\Institution;
use App\Models\User;

class AttendanceRecordPolicy
{
    /**
     * Determine whether the user can view any attendance records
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
     * Determine whether the user can view an attendance record.
     */
    public function view(User $user, AttendanceRecord $attendanceRecord): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseStudentInstitution = $this->getCourseStudentInstitution(
            $attendanceRecord
        );
        $lectureSessionInstitution = $this->getLectureSessionInstitution(
            $attendanceRecord
        );

        if (!$courseStudentInstitution || !$lectureSessionInstitution) {
            return false;
        }

        if ($courseStudentInstitution->id !== $lectureSessionInstitution->id) {
            return false;
        }

        if ($courseStudentInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->hasActiveInstitutionRole($user, $courseStudentInstitution);
    }

    /**
     * Determine whether the user can create attendance records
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
            && $this->hasActiveInstitutionRole($user, $institution);
    }

    /**
     * Determine whether the user can update an attendance record.
     */
    public function update(User $user, AttendanceRecord $attendanceRecord): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseStudentInstitution = $this->getCourseStudentInstitution(
            $attendanceRecord
        );
        $lectureSessionInstitution = $this->getLectureSessionInstitution(
            $attendanceRecord
        );

        if (!$courseStudentInstitution || !$lectureSessionInstitution) {
            return false;
        }

        if ($courseStudentInstitution->id !== $lectureSessionInstitution->id) {
            return false;
        }

        if ($courseStudentInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        // Administrators may manage any attendance record in their institution.
        if ($this->isActiveInstitutionAdmin($user, $courseStudentInstitution)) {
            return true;
        }

        // Lecturers may manage attendance only for lecture sessions assigned
        // to their active institution membership.
        $membership = $attendanceRecord->lectureSession
            ? $attendanceRecord->lectureSession->institutionMembership
            : null;

        if (!$membership || $membership->user_id !== $user->id) {
            return false;
        }

        if ($membership->status !== MembershipStatus::ACTIVE->value) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseStudentInstitution)
            || $this->hasActiveInstitutionRole($user, $courseStudentInstitution);
    }

    /**
     * Determine whether the user can delete an attendance record.
     */
    public function delete(User $user, AttendanceRecord $attendanceRecord): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseStudentInstitution = $this->getCourseStudentInstitution(
            $attendanceRecord
        );
        $lectureSessionInstitution = $this->getLectureSessionInstitution(
            $attendanceRecord
        );

        if (!$courseStudentInstitution || !$lectureSessionInstitution) {
            return false;
        }

        if ($courseStudentInstitution->id !== $lectureSessionInstitution->id) {
            return false;
        }

        if ($courseStudentInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseStudentInstitution);
    }

    /**
     * Determine whether the user can restore an attendance record.
     */
    public function restore(User $user, AttendanceRecord $attendanceRecord): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($user->is_super_user) {
            return true;
        }

        $courseStudentInstitution = $this->getCourseStudentInstitution(
            $attendanceRecord
        );
        $lectureSessionInstitution = $this->getLectureSessionInstitution(
            $attendanceRecord
        );

        if (!$courseStudentInstitution || !$lectureSessionInstitution) {
            return false;
        }

        if ($courseStudentInstitution->id !== $lectureSessionInstitution->id) {
            return false;
        }

        if ($courseStudentInstitution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $this->isActiveInstitutionAdmin($user, $courseStudentInstitution);
    }

    /**
     * Determine whether the user can permanently delete an attendance record.
     */
    public function forceDelete(User $user, AttendanceRecord $attendanceRecord): bool
    {
        return $this->isActiveSuperUser($user);
    }

    /**
     * Resolve the institution for an attendance record through its course
     * enrolment.
     */
    private function getCourseStudentInstitution(
        AttendanceRecord $attendanceRecord
    ): ?Institution {
        $courseStudent = $attendanceRecord->courseStudent;

        if (!$courseStudent) {
            return null;
        }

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
     * Resolve the institution for an attendance record through its
     * lecture session.
     */
    private function getLectureSessionInstitution(
        AttendanceRecord $attendanceRecord
    ): ?Institution {
        $lectureSession = $attendanceRecord->lectureSession;

        if (!$lectureSession) {
            return null;
        }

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
