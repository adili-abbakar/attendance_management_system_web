<?php

namespace App\Support\Api;

class ErrorCode
{
    // Device-related error codes
    public const DEVICE_REVOKED = 'DEVICE_REVOKED';
    public const DEVICE_NOT_FOUND = 'DEVICE_NOT_FOUND';
    public const DEVICE_ALREADY_REGISTERED = 'DEVICE_ALREADY_REGISTERED';

    // Synchronization-related error codes
    public const SYNC_CONFLICT = 'SYNC_CONFLICT';
    public const SYNC_CHECKPOINT_INVALID = 'SYNC_CHECKPOINT_INVALID';
    public const SYNC_INTERRUPTED = 'SYNC_INTERRUPTED';

    // Record-related error codes
    public const DUPLICATE_RECORD = 'DUPLICATE_RECORD';
    public const RECORD_NOT_FOUND = 'RECORD_NOT_FOUND';
    public const RECORD_ALREADY_EXISTS = 'RECORD_ALREADY_EXISTS';
    public const INVALID_UUID = 'INVALID_UUID';

    // Tenant/ownership error codes
    public const TENANT_MISMATCH = 'TENANT_MISMATCH';
    public const INSTITUTION_NOT_FOUND = 'INSTITUTION_NOT_FOUND';
    public const MEMBERSHIP_NOT_FOUND = 'MEMBERSHIP_NOT_FOUND';
    public const INSUFFICIENT_ROLE = 'INSUFFICIENT_ROLE';

    // Authentication/authorization error codes
    public const INVALID_CREDENTIALS = 'INVALID_CREDENTIALS';
    public const TOKEN_EXPIRED = 'TOKEN_EXPIRED';
    public const TOKEN_INVALID = 'TOKEN_INVALID';
    public const ACCOUNT_INACTIVE = 'ACCOUNT_INACTIVE';
    public const ACCOUNT_SUSPENDED = 'ACCOUNT_SUSPENDED';

    // General error codes
    public const INVALID_REQUEST = 'INVALID_REQUEST';
    public const OPERATION_NOT_ALLOWED = 'OPERATION_NOT_ALLOWED';
    public const RESOURCE_LOCKED = 'RESOURCE_LOCKED';
}
