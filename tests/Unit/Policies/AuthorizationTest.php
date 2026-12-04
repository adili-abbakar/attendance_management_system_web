<?php

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Device;
use App\Models\User;
use App\Policies\DevicePolicy;

beforeEach(function () {
    \Mockery::close();
});

function makeUser(array $attributes = []): User
{
    $user = new User();
    $user->setRawAttributes(array_merge([
        'id' => 1,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'is_super_user' => false,
        'status' => AccountStatus::ACTIVE->value,
    ], $attributes), true);

    return $user;
}

function makeSuperUser(): User
{
    $user = new User();
    $user->setRawAttributes([
        'id' => 99,
        'name' => 'Super User',
        'email' => 'super@example.com',
        'is_super_user' => true,
        'status' => AccountStatus::ACTIVE->value,
    ], true);

    return $user;
}

function makeInactiveUser(): User
{
    $user = new User();
    $user->setRawAttributes([
        'id' => 2,
        'name' => 'Inactive User',
        'email' => 'inactive@example.com',
        'is_super_user' => false,
        'status' => AccountStatus::INACTIVE->value,
    ], true);

    return $user;
}

function makeSuspendedUser(): User
{
    $user = new User();
    $user->setRawAttributes([
        'id' => 3,
        'name' => 'Suspended User',
        'email' => 'suspended@example.com',
        'is_super_user' => false,
        'status' => AccountStatus::SUSPENDED->value,
    ], true);

    return $user;
}

describe('DevicePolicy', function () {
    test('active user can view their own devices', function () {
        $policy = new DevicePolicy();
        $user = makeUser();
        $device = new Device();
        $device->setRawAttributes([
            'id' => 1,
            'user_id' => $user->id,
            'device_name' => 'My Phone',
        ], true);

        expect($policy->view($user, $device))->toBeTrue();
        expect($policy->update($user, $device))->toBeTrue();
        expect($policy->delete($user, $device))->toBeTrue();
    });

    test('user cannot view another user device', function () {
        $policy = new DevicePolicy();
        $user = makeUser(['id' => 1]);
        $otherUserDevice = new Device();
        $otherUserDevice->setRawAttributes([
            'id' => 2,
            'user_id' => 999,
            'device_name' => "Someone else's phone",
        ], true);

        expect($policy->view($user, $otherUserDevice))->toBeFalse();
        expect($policy->update($user, $otherUserDevice))->toBeFalse();
    });

    test('inactive user cannot create device', function () {
        $policy = new DevicePolicy();
        $user = makeInactiveUser();

        expect($policy->create($user))->toBeFalse();
    });

    test('suspended user cannot create device', function () {
        $policy = new DevicePolicy();
        $user = makeSuspendedUser();

        expect($policy->create($user))->toBeFalse();
    });

    test('super user can force delete any device', function () {
        $policy = new DevicePolicy();
        $user = makeSuperUser();
        $device = new Device();
        $device->setRawAttributes(['id' => 1], true);

        expect($policy->forceDelete($user, $device))->toBeTrue();
    });

    test('viewAny returns true for active user', function () {
        $policy = new DevicePolicy();
        $user = makeUser();

        expect($policy->viewAny($user))->toBeTrue();
    });

    test('viewAny returns false for inactive user', function () {
        $policy = new DevicePolicy();
        $user = makeInactiveUser();

        expect($policy->viewAny($user))->toBeFalse();
    });

    test('restore returns true for active user on own device', function () {
        $policy = new DevicePolicy();
        $user = makeUser();
        $device = new Device();
        $device->setRawAttributes([
            'id' => 1,
            'user_id' => $user->id,
        ], true);

        expect($policy->restore($user, $device))->toBeTrue();
    });
});
