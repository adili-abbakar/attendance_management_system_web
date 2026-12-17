<?php

use App\Exceptions\BusinessRuleException;
use App\Exceptions\SynchronizationException;
use App\Support\Api\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            require base_path('routes/api/health.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            // HttpResponseException already carries a formatted response
            // (e.g. from ApiRequest::failedValidation())
            if ($e instanceof HttpResponseException) {
                return $e->getResponse();
            }

            // Custom business/synchronization exceptions with error codes
            if ($e instanceof BusinessRuleException || $e instanceof SynchronizationException) {
                return ApiResponse::failure(
                    $e->getMessage(),
                    ['code' => $e->getErrorCode()],
                    $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR
                );
            }

            // Model not found
            if ($e instanceof ModelNotFoundException) {
                return ApiResponse::notFound();
            }

            // Route not found (404 from abort(404) or missing route)
            if ($e instanceof NotFoundHttpException) {
                return ApiResponse::notFound();
            }

            // Authentication
            if ($e instanceof AuthenticationException) {
                return ApiResponse::unauthenticated();
            }

            // Authorization — Laravel 13's prepareException() converts
            // AuthorizationException to HttpException(403) before callbacks run,
            // so we check for HttpException with status 403.
            if ($e instanceof AuthorizationException || ($e instanceof HttpException && $e->getStatusCode() === 403)) {
                return ApiResponse::forbidden();
            }

            // Rate limiting
            if ($e instanceof ThrottleRequestsException) {
                return ApiResponse::tooManyRequests();
            }

            // Validation exceptions from controller validate() calls
            if ($e instanceof ValidationException) {
                return ApiResponse::validationFailure(
                    $e->validator->errors()->toArray(),
                    $e->getMessage()
                );
            }

            // Unexpected server error — do not expose internals
            return ApiResponse::serverError();
        });
    })->create();
