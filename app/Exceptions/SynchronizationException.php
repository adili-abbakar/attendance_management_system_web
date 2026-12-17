<?php

namespace App\Exceptions;

use App\Support\Api\ErrorCode;
use Throwable;

class SynchronizationException extends \Exception
{
    protected string $errorCode;

    /**
     * Create a new synchronization exception instance.
     *
     * @param  string  $message  Human-readable error message
     * @param  string  $errorCode  Application-specific error code
     * @param  int  $httpStatus  HTTP status code
     * @param  \Throwable|null  $previous  Previous exception
     */
    public function __construct(
        string $message = 'A synchronization error occurred.',
        string $errorCode = ErrorCode::SYNC_CONFLICT,
        int $httpStatus = 422,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $httpStatus, $previous);
        $this->errorCode = $errorCode;
    }

    /**
     * Get the application-specific error code.
     *
     * @return string
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}
