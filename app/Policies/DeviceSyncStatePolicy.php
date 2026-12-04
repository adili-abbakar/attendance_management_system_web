<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Device;
use App\Models\DeviceSyncState;
use App\Models\Institution;
use App\Models\User;

class DeviceSyncStatePolicy
{
    /**
     * Determine whether the user can view any sync states
     * for a device. Users may only view sync states for
     * their own devices.
     */
    public function viewAny(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($device->user_id !== $user->id) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can view a sync state.
     * Accessible only through the owning device and an
     * active institutional membership.
     */
    public function view(User $user, DeviceSyncState $syncState): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        $device = $syncState->device;

        if (!$device || $device->user_id !== $user->id) {
            return false;
        }

        if ($device->revoked_at !== null) {
            return false;
        }

        $institution = $syncState->institution;

        if (!$institution || $institution->status !== InstitutionStatus::ACTIVE) {
            return false;
        }

        return $user->memberships()
            ->where('institution_id', $institution->id)
            ->where('status', MembershipStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Determine whether the user can create a sync state.
     * Users may create sync states for their own devices.
     */
    public function create(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        if ($device->user_id !== $user->id) {
            return false;
        }

        if ($device->revoked_at !== null) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can update a sync state.
     * Users may update sync states for their own devices.
     */
    public function update(User $user, DeviceSyncState $syncState): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        $device = $syncState->device;

        if (!$device || $device->user_id !== $user->id) {
            return false;
        }

        if ($device->revoked_at !== null) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can delete a sync state.
     * Users may delete sync states for their own devices.
     */
    public function delete(User $user, DeviceSyncState $syncState): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        $device = $syncState->device;

        if (!$device || $device->user_id !== $user->id) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can restore a sync state.
     * Users may restore sync states for their own devices.
     */
    public function restore(User $user, DeviceSyncState $syncState): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        $device = $syncState->device;

        if (!$device || $device->user_id !== $user->id) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can permanently delete a sync state.
     * Only Super Users may force-delete sync states.
     */
    public function forceDelete(User $user, DeviceSyncState $syncState): bool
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
}
