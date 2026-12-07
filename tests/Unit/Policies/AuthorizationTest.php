<?php

use App\Enums\AccountStatus;
use App\Enums\InstitutionRole;
use App\Enums\InstitutionStatus;
use App\Enums\MembershipStatus;
use App\Models\Device;
use App\Models\DeviceSyncState;
use App\Models\Faculty;
use App\Models\Institution;
use App\Models\InstitutionMembership;
use App\Models\User;
use App\Policies\DevicePolicy;
use App\Policies\FacultyPolicy;
use App\Policies\DeviceSyncStatePolicy;
use App\Policies\InstitutionMembershipPolicy;
use App\Policies\InstitutionPolicy;

beforeEach(function () {
    \Mockery::close();
});

/**
 * Query builder stub that returns a fixed exists() value and supports chained where().
 * Used for memberships() which is called as a method (not property access).
 */
class PolicyQueryStub
{
    private bool $exists;

    public function __construct(bool $exists)
    {
        $this->exists = $exists;
    }

    public function where($column, $value = null, $operator = null): self
    {
        return $this;
    }

    public function orWhere($column, $value = null, $operator = null): self
    {
        return $this;
    }

    public function exists(): bool
    {
        return $this->exists;
    }
}

/**
 * Build a User with setRawAttributes (no DB) and an overridable memberships() stub.
 * All constructor args optional so Laravel's HasEvents::boot() can call new static().
 */
function makeUser(array $attributes = [], bool $membershipsExist = false): User
{
    return new class($attributes, $membershipsExist) extends User
    {
        private bool $membershipsExist;

        public function __construct(array $attributes = [], bool $membershipsExist = false)
        {
            parent::__construct();
            $this->membershipsExist = $membershipsExist;
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'name' => 'Test User',
                'email' => 'test@example.com',
                'is_super_user' => false,
                'status' => AccountStatus::ACTIVE->value,
            ], $attributes), true);
        }

        public function memberships()
        {
            return new PolicyQueryStub($this->membershipsExist);
        }
    };
}

function makeInactiveUser(): User
{
    return makeUser(['status' => AccountStatus::INACTIVE->value]);
}

function makeSuperUser(): User
{
    return makeUser(['id' => 99, 'is_super_user' => true], true);
}

function makeSuspendedUser(): User
{
    return makeUser(['id' => 3, 'status' => AccountStatus::SUSPENDED->value]);
}

/**
 * Build an Institution with setRawAttributes (no DB).
 */
function makeInstitution(array $attributes = []): Institution
{
    return new class($attributes) extends Institution
    {
        public function __construct(array $attributes = [])
        {
            parent::__construct();
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'name' => 'Test Institution',
                'email' => 'inst@example.com',
                'status' => InstitutionStatus::ACTIVE->value,
            ], $attributes), true);
        }
    };
}

/**
 * Build a Device with setRawAttributes (no DB).
 * Override casts() to avoid datetime casts that require a DB connection.
 */
function makeDevice(array $attributes = []): Device
{
    return new class($attributes) extends Device
    {
        protected function casts(): array
        {
            return [];
        }

        public function __construct(array $attributes = [])
        {
            parent::__construct();
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'uuid' => 'test-uuid-device',
                'installation_uuid' => 'test-installation-uuid',
                'device_name' => 'Test Device',
                'platform' => 'ios',
                'app_version' => '1.0.0',
                'user_id' => 1,
                'last_seen_at' => null,
                'revoked_at' => null,
            ], $attributes), true);
        }
    };
}

/**
 * Build a Faculty with setRawAttributes + institution set as a relation.
 */
function makeFaculty(array $attributes = [], ?Institution $institution = null): Faculty
{
    $inst = $institution ?? makeInstitution();

    return new class($attributes, $inst) extends Faculty
    {
        public function __construct(array $attributes = [], Institution $institution = null)
        {
            parent::__construct();
            $inst = $institution ?? makeInstitution();
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'uuid' => 'test-uuid-faculty',
                'name' => 'Test Faculty',
                'institution_id' => $inst->id,
                'status' => 'active',
            ], $attributes), true);
            $this->setRelation('institution', $inst);
        }
    };
}

/**
 * Build a DeviceSyncState with setRawAttributes + device/institution as relations.
 */
function makeDeviceSyncState(
    array $attributes = [],
    ?Device $device = null,
    ?Institution $institution = null
): DeviceSyncState
{
    $dev = $device ?? makeDevice();
    $inst = $institution ?? makeInstitution();

    return new class($attributes, $dev, $inst) extends DeviceSyncState
    {
        public function __construct(
            array $attributes = [],
            Device $device = null,
            Institution $institution = null
        ) {
            parent::__construct();
            $dev = $device ?? makeDevice();
            $inst = $institution ?? makeInstitution();
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'uuid' => 'test-uuid-sync',
                'device_id' => $dev->id,
                'institution_id' => $inst->id,
                'scope_key' => 'courses',
                'last_downloaded_at' => null,
                'last_uploaded_at' => null,
                'last_full_sync_at' => null,
            ], $attributes), true);
            $this->setRelation('device', $dev);
            $this->setRelation('institution', $inst);
        }
    };
}

/**
 * Build an InstitutionMembership with setRawAttributes + institution/user as relations.
 */
function makeInstitutionMembership(
    array $attributes = [],
    ?Institution $institution = null,
    ?User $user = null
): InstitutionMembership
{
    $inst = $institution ?? makeInstitution();
    $usr = $user ?? makeUser();

    return new class($attributes, $inst, $usr) extends InstitutionMembership
    {
        public function __construct(
            array $attributes = [],
            Institution $institution = null,
            User $user = null
        ) {
            parent::__construct();
            $inst = $institution ?? makeInstitution();
            $usr = $user ?? makeUser();
            $this->setRawAttributes(array_merge([
                'id' => 1,
                'uuid' => 'test-uuid-membership',
                'user_id' => $usr->id,
                'institution_id' => $inst->id,
                'role' => InstitutionRole::LECTURER->value,
                'status' => MembershipStatus::ACTIVE->value,
                'joined_at' => '2026-01-01 00:00:00',
            ], $attributes), true);
            $this->setRelation('institution', $inst);
            $this->setRelation('user', $usr);
        }
    };
}

describe('DevicePolicy', function () {
    test('active user can view their own devices', function () {
        $user = makeUser();
        $device = makeDevice(['user_id' => $user->id]);

        $policy = new DevicePolicy();

        expect($policy->view($user, $device))->toBeTrue();
        expect($policy->update($user, $device))->toBeTrue();
        expect($policy->delete($user, $device))->toBeTrue();
    });

    test('user cannot view another user device', function () {
        $user = makeUser(['id' => 1]);
        $otherUserDevice = makeDevice(['user_id' => 999]);

        $policy = new DevicePolicy();

        expect($policy->view($user, $otherUserDevice))->toBeFalse();
        expect($policy->update($user, $otherUserDevice))->toBeFalse();
        expect($policy->delete($user, $otherUserDevice))->toBeFalse();
    });

    test('inactive user cannot create device', function () {
        $user = makeInactiveUser();

        $policy = new DevicePolicy();

        expect($policy->create($user))->toBeFalse();
    });

    test('suspended user cannot create device', function () {
        $user = makeSuspendedUser();

        $policy = new DevicePolicy();

        expect($policy->create($user))->toBeFalse();
    });

    test('super user can force delete any device', function () {
        $user = makeSuperUser();
        $device = makeDevice(['id' => 1]);

        $policy = new DevicePolicy();

        expect($policy->forceDelete($user, $device))->toBeTrue();
    });

    test('viewAny returns true for active user', function () {
        $user = makeUser();

        $policy = new DevicePolicy();

        expect($policy->viewAny($user))->toBeTrue();
    });

    test('viewAny returns false for inactive user', function () {
        $user = makeInactiveUser();

        $policy = new DevicePolicy();

        expect($policy->viewAny($user))->toBeFalse();
    });

    test('restore returns true for active user on own device', function () {
        $user = makeUser();
        $device = makeDevice(['user_id' => $user->id]);

        $policy = new DevicePolicy();

        expect($policy->restore($user, $device))->toBeTrue();
    });

    test('restore returns false for another user device', function () {
        $user = makeUser(['id' => 1]);
        $device = makeDevice(['user_id' => 999]);

        $policy = new DevicePolicy();

        expect($policy->restore($user, $device))->toBeFalse();
    });
});

describe('InstitutionPolicy', function () {
    test('super user can view any institution', function () {
        $user = makeSuperUser();
        $institution = makeInstitution();

        $policy = new InstitutionPolicy();

        expect($policy->viewAny($user))->toBeTrue();
        expect($policy->view($user, $institution))->toBeTrue();
    });

    test('inactive user cannot view any institution', function () {
        $user = makeInactiveUser();

        $policy = new InstitutionPolicy();

        expect($policy->viewAny($user))->toBeFalse();
    });

    test('active user with lecturer role can view active institution', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionPolicy();

        expect($policy->view($user, $institution))->toBeTrue();
    });

    test('active user without membership cannot view institution', function () {
        $user = makeUser([], false);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionPolicy();

        expect($policy->view($user, $institution))->toBeFalse();
    });

    test('inactive institution cannot be viewed by non-super-user', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::INACTIVE->value]);

        $policy = new InstitutionPolicy();

        expect($policy->view($user, $institution))->toBeFalse();
    });

    test('only super user can create institution', function () {
        $policy = new InstitutionPolicy();

        expect($policy->create(makeSuperUser()))->toBeTrue();
        expect($policy->create(makeUser()))->toBeFalse();
    });

    test('only super user can delete institution', function () {
        $institution = makeInstitution();
        $policy = new InstitutionPolicy();

        expect($policy->delete(makeSuperUser(), $institution))->toBeTrue();
        expect($policy->delete(makeUser(), $institution))->toBeFalse();
    });

    test('institution admin can update active institution', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionPolicy();

        expect($policy->update($user, $institution))->toBeTrue();
    });

    test('super user can force delete any institution', function () {
        $user = makeSuperUser();
        $institution = makeInstitution();

        $policy = new InstitutionPolicy();

        expect($policy->forceDelete($user, $institution))->toBeTrue();
    });

    test('institution admin can manage members', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionPolicy();

        expect($policy->manageMembers($user, $institution))->toBeTrue();
    });
});

describe('FacultyPolicy', function () {
    test('super user can view any faculty', function () {
        $user = makeSuperUser();
        $institution = makeInstitution();
        $faculty = makeFaculty([], $institution);

        $policy = new FacultyPolicy();

        expect($policy->viewAny($user, $institution))->toBeTrue();
        expect($policy->view($user, $faculty))->toBeTrue();
    });

    test('inactive user cannot view faculties', function () {
        $user = makeInactiveUser();
        $institution = makeInstitution();

        $policy = new FacultyPolicy();

        expect($policy->viewAny($user, $institution))->toBeFalse();
    });

    test('active user with active role can view faculty in active institution', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);
        $faculty = makeFaculty([], $institution);

        $policy = new FacultyPolicy();

        expect($policy->view($user, $faculty))->toBeTrue();
    });

    test('faculty in inactive institution cannot be viewed', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::INACTIVE->value]);
        $faculty = makeFaculty([], $institution);

        $policy = new FacultyPolicy();

        expect($policy->view($user, $faculty))->toBeFalse();
    });

    test('institution admin can create faculty in active institution', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new FacultyPolicy();

        expect($policy->create($user, $institution))->toBeTrue();
    });

    test('non-admin cannot create faculty', function () {
        $user = makeUser([], false);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new FacultyPolicy();

        expect($policy->create($user, $institution))->toBeFalse();
    });

    test('super user can force delete any faculty', function () {
        $user = makeSuperUser();
        $faculty = makeFaculty();

        $policy = new FacultyPolicy();

        expect($policy->forceDelete($user, $faculty))->toBeTrue();
    });
});

describe('DeviceSyncStatePolicy', function () {
    test('active user can view sync states for their own device', function () {
        $user = makeUser(['id' => 1], true);
        $device = makeDevice(['user_id' => 1, 'revoked_at' => null]);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);
        $syncState = makeDeviceSyncState([], $device, $institution);

        $policy = new DeviceSyncStatePolicy();

        expect($policy->viewAny($user, $device))->toBeTrue();
        expect($policy->view($user, $syncState))->toBeTrue();
    });

    test('user cannot view sync states for another user device', function () {
        $user = makeUser(['id' => 1]);
        $device = makeDevice(['user_id' => 999]);
        $syncState = makeDeviceSyncState([], $device);

        $policy = new DeviceSyncStatePolicy();

        expect($policy->viewAny($user, $device))->toBeFalse();
    });

    test('inactive user cannot view sync states', function () {
        $user = makeInactiveUser();
        $device = makeDevice();

        $policy = new DeviceSyncStatePolicy();

        expect($policy->viewAny($user, $device))->toBeFalse();
    });

    test('revoked device sync state cannot be viewed', function () {
        $user = makeUser(['id' => 1], true);
        $device = makeDevice(['user_id' => 1, 'revoked_at' => '2026-01-01 00:00:00']);
        $syncState = makeDeviceSyncState([], $device);

        $policy = new DeviceSyncStatePolicy();

        expect($policy->view($user, $syncState))->toBeFalse();
    });

    test('inactive institution blocks sync state view', function () {
        $user = makeUser(['id' => 1], true);
        $device = makeDevice(['user_id' => 1, 'revoked_at' => null]);
        $institution = makeInstitution(['status' => InstitutionStatus::INACTIVE->value]);
        $syncState = makeDeviceSyncState([], $device, $institution);

        $policy = new DeviceSyncStatePolicy();

        expect($policy->view($user, $syncState))->toBeFalse();
    });

    test('super user can force delete any sync state', function () {
        $user = makeSuperUser();
        $syncState = makeDeviceSyncState();

        $policy = new DeviceSyncStatePolicy();

        expect($policy->forceDelete($user, $syncState))->toBeTrue();
    });

    test('active user can create sync state for own device', function () {
        $user = makeUser(['id' => 1]);
        $device = makeDevice(['user_id' => 1, 'revoked_at' => null]);

        $policy = new DeviceSyncStatePolicy();

        expect($policy->create($user, $device))->toBeTrue();
    });
});

describe('InstitutionMembershipPolicy', function () {
    test('super user can view any membership', function () {
        $user = makeSuperUser();
        $institution = makeInstitution();
        $membership = makeInstitutionMembership([], $institution, makeUser());

        $policy = new InstitutionMembershipPolicy();

        expect($policy->viewAny($user, $institution))->toBeTrue();
        expect($policy->view($user, $membership))->toBeTrue();
    });

    test('inactive user cannot view memberships', function () {
        $user = makeInactiveUser();
        $institution = makeInstitution();

        $policy = new InstitutionMembershipPolicy();

        expect($policy->viewAny($user, $institution))->toBeFalse();
    });

    test('member can view membership in own active institution', function () {
        $user = makeUser(['id' => 1], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);
        $membership = makeInstitutionMembership([], $institution, $user);

        $policy = new InstitutionMembershipPolicy();

        expect($policy->view($user, $membership))->toBeTrue();
    });

    test('member cannot view super user membership', function () {
        $user = makeUser(['id' => 1], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);
        $superUser = makeSuperUser();
        $membership = makeInstitutionMembership([], $institution, $superUser);

        $policy = new InstitutionMembershipPolicy();

        expect($policy->view($user, $membership))->toBeFalse();
    });

    test('institution admin can create memberships', function () {
        $user = makeUser([], true);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionMembershipPolicy();

        expect($policy->create($user, $institution))->toBeTrue();
    });

    test('non-admin cannot create memberships', function () {
        $user = makeUser([], false);
        $institution = makeInstitution(['status' => InstitutionStatus::ACTIVE->value]);

        $policy = new InstitutionMembershipPolicy();

        expect($policy->create($user, $institution))->toBeFalse();
    });

    test('super user can force delete any membership', function () {
        $user = makeSuperUser();
        $membership = makeInstitutionMembership();

        $policy = new InstitutionMembershipPolicy();

        expect($policy->forceDelete($user, $membership))->toBeTrue();
    });
});
