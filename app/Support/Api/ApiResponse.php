<?php

namespace App\Support\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ApiResponse
{
    /**
     * Create a successful API response.
     *
     * @param  mixed  $data  The response data
     * @param  string  $message  Human-readable success message
     * @param  int  $httpStatus  HTTP status code
     * @return JsonResponse
     */
    public static function success(
        mixed $data = null,
        string $message = 'Request completed successfully.',
        int $httpStatus = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'errors' => null,
        ], $httpStatus);
    }

    /**
     * Create a created resource API response.
     *
     * @param  mixed  $data  The created resource data
     * @param  string  $message  Human-readable success message
     * @return JsonResponse
     */
    public static function created(mixed $data = null, string $message = 'Resource created successfully.'): JsonResponse
    {
        return self::success($data, $message, Response::HTTP_CREATED);
    }

    /**
     * Create a failure API response.
     *
     * @param  string  $message  Human-readable error message
     * @param  mixed  $errors  Structured error details (optional)
     * @param  int  $httpStatus  HTTP status code
     * @return JsonResponse
     */
    public static function failure(
        string $message = 'Request failed.',
        mixed $errors = null,
        int $httpStatus = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        return response()->json([
            'status' => 'failure',
            'message' => $message,
            'data' => null,
            'errors' => $errors,
        ], $httpStatus);
    }

    /**
     * Create a partial success API response.
     *
     * @param  mixed  $data  Successfully processed records and summary
     * @param  mixed  $errors  Details of failed records
     * @param  string  $message  Summary message
     * @param  int  $httpStatus  HTTP status code
     * @return JsonResponse
     */
    public static function partial(
        mixed $data = null,
        mixed $errors = null,
        string $message = 'Partial success.',
        int $httpStatus = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'status' => 'partial',
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
        ], $httpStatus);
    }

    /**
     * Create an unauthenticated API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function unauthenticated(string $message = 'Unauthenticated.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Create a forbidden API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function forbidden(string $message = 'Forbidden.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_FORBIDDEN);
    }

    /**
     * Create a not found API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function notFound(string $message = 'Resource not found.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_NOT_FOUND);
    }

    /**
     * Create a validation failure API response.
     *
     * @param  array  $errors  Validation error details
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function validationFailure(array $errors = [], string $message = 'Validation failed.'): JsonResponse
    {
        return self::failure($message, $errors, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Create a conflict API response.
     *
     * @param  string  $message  Human-readable error message
     * @param  mixed  $errors  Conflict details (optional)
     * @return JsonResponse
     */
    public static function conflict(string $message = 'Conflict.', mixed $errors = null): JsonResponse
    {
        return self::failure($message, $errors, Response::HTTP_CONFLICT);
    }

    /**
     * Create a too many requests API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function tooManyRequests(string $message = 'Too many requests.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_TOO_MANY_REQUESTS);
    }

    /**
     * Create an internal server error API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function serverError(string $message = 'Internal server error.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Create a service unavailable API response.
     *
     * @param  string  $message  Human-readable error message
     * @return JsonResponse
     */
    public static function serviceUnavailable(string $message = 'Service unavailable.'): JsonResponse
    {
        return self::failure($message, null, Response::HTTP_SERVICE_UNAVAILABLE);
    }
}
