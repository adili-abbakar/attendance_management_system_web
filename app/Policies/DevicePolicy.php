<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Models\Device;
use App\Models\User;

class DevicePolicy
{
    /**
     * Determine whether the user can view any devices.
     * Users may only view their own registered devices.
     */
    public function viewAny(User $user): bool
    {
        return $this->isActiveUser($user);
    }

    /**
     * Determine whether the user can view a device.
     * Users may only view their own devices.
     */
    public function view(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        return $device->user_id === $user->id;
    }

    /**
     * Determine whether the user can create a device.
     * Any active user may register a device.
     */
    public function create(User $user): bool
    {
        return $this->isActiveUser($user);
    }

    /**
     * Determine whether the user can update a device.
     * Users may only update their own devices.
     */
    public function update(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        return $device->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete a device.
     * Users may only delete their own devices.
     */
    public function delete(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        return $device->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore a device.
     * Users may only restore their own devices.
     */
    public function restore(User $user, Device $device): bool
    {
        if (!$this->isActiveUser($user)) {
            return false;
        }

        return $device->user_id === $user->id;
    }

    /**
     * Determine whether the user can permanently delete a device.
     * Only Super Users may force-delete devices.
     */
    public function forceDelete(User $user, Device $device): bool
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
