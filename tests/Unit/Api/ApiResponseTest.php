<?php

use App\Support\Api\ErrorCode;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\SynchronizationException;

it('has application-specific error codes', function () {
    expect(ErrorCode::DEVICE_REVOKED)->toBe('DEVICE_REVOKED');
    expect(ErrorCode::SYNC_CONFLICT)->toBe('SYNC_CONFLICT');
    expect(ErrorCode::DUPLICATE_RECORD)->toBe('DUPLICATE_RECORD');
    expect(ErrorCode::TENANT_MISMATCH)->toBe('TENANT_MISMATCH');
    expect(ErrorCode::INVALID_UUID)->toBe('INVALID_UUID');
    expect(ErrorCode::ACCOUNT_INACTIVE)->toBe('ACCOUNT_INACTIVE');
    expect(ErrorCode::INVALID_REQUEST)->toBe('INVALID_REQUEST');
    expect(ErrorCode::RESOURCE_LOCKED)->toBe('RESOURCE_LOCKED');
});

it('BusinessRuleException carries error code and HTTP status', function () {
    $e = new BusinessRuleException(
        'Device is revoked.',
        ErrorCode::DEVICE_REVOKED,
        403
    );

    expect($e->getMessage())->toBe('Device is revoked.');
    expect($e->getErrorCode())->toBe(ErrorCode::DEVICE_REVOKED);
    expect($e->getCode())->toBe(403);
});

it('SynchronizationException carries error code and HTTP status', function () {
    $e = new SynchronizationException(
        'Sync conflict on record.',
        ErrorCode::SYNC_CONFLICT,
        409
    );

    expect($e->getMessage())->toBe('Sync conflict on record.');
    expect($e->getErrorCode())->toBe(ErrorCode::SYNC_CONFLICT);
    expect($e->getCode())->toBe(409);
});

it('BusinessRuleException uses sensible defaults', function () {
    $e = new BusinessRuleException();

    expect($e->getMessage())->toBe('A business rule was violated.');
    expect($e->getErrorCode())->toBe(ErrorCode::INVALID_REQUEST);
    expect($e->getCode())->toBe(422);
});

it('SynchronizationException uses sensible defaults', function () {
    $e = new SynchronizationException();

    expect($e->getMessage())->toBe('A synchronization error occurred.');
    expect($e->getErrorCode())->toBe(ErrorCode::SYNC_CONFLICT);
    expect($e->getCode())->toBe(422);
});
