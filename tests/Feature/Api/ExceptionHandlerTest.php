<?php

use App\Exceptions\BusinessRuleException;
use App\Exceptions\SynchronizationException;
use App\Support\Api\ErrorCode;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Exception handler rendering tests.
 *
 * Registers temporary routes that throw each exception type,
 * then verifies the response uses the standard four-field API
 * envelope with the correct HTTP status code.
 */
beforeEach(function () {
    Route::prefix('api/v1/exception-test')->group(function () {
        Route::get('/business-rule', function () {
            throw new BusinessRuleException(
                'Device is revoked.',
                ErrorCode::DEVICE_REVOKED,
                403
            );
        });

        Route::get('/synchronization', function () {
            throw new SynchronizationException(
                'Sync conflict on record.',
                ErrorCode::SYNC_CONFLICT,
                409
            );
        });

        Route::get('/validation', function () {
            throw ValidationException::withMessages([
                'email' => ['The email field is required.'],
            ]);
        });

        Route::get('/authentication', function () {
            throw new AuthenticationException('Unauthenticated.');
        });

        Route::get('/authorization', function () {
            throw new AuthorizationException('Forbidden.');
        });

        Route::get('/model-not-found', function () {
            throw new ModelNotFoundException();
        });

        Route::get('/route-not-found', function () {
            throw new NotFoundHttpException();
        });

        Route::get('/throttle', function () {
            throw new ThrottleRequestsException();
        });

        Route::get('/unexpected', function () {
            throw new \RuntimeException('Something unexpected happened.');
        });
    });
});

it('renders BusinessRuleException with error code and HTTP status', function () {
    $response = $this->get('/api/v1/exception-test/business-rule');

    $response->assertStatus(403);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['message'])->toBe('Device is revoked.');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBe(['code' => 'DEVICE_REVOKED']);
});

it('renders SynchronizationException with error code and HTTP status', function () {
    $response = $this->get('/api/v1/exception-test/synchronization');

    $response->assertStatus(409);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['message'])->toBe('Sync conflict on record.');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBe(['code' => 'SYNC_CONFLICT']);
});

it('renders ValidationException with HTTP 422 and field errors', function () {
    $response = $this->get('/api/v1/exception-test/validation');

    $response->assertStatus(422);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors']['email'])->toBeArray();
});

it('renders AuthenticationException with HTTP 401', function () {
    $response = $this->get('/api/v1/exception-test/authentication');

    $response->assertStatus(401);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('renders AuthorizationException with HTTP 403', function () {
    $response = $this->get('/api/v1/exception-test/authorization');

    $response->assertStatus(403);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('renders ModelNotFoundException with HTTP 404', function () {
    $response = $this->get('/api/v1/exception-test/model-not-found');

    $response->assertStatus(404);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('renders NotFoundHttpException with HTTP 404', function () {
    $response = $this->get('/api/v1/exception-test/route-not-found');

    $response->assertStatus(404);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('renders ThrottleRequestsException with HTTP 429', function () {
    $response = $this->get('/api/v1/exception-test/throttle');

    $response->assertStatus(429);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('renders unexpected exceptions with HTTP 500 and no internals', function () {
    $response = $this->get('/api/v1/exception-test/unexpected');

    $response->assertStatus(500);
    $content = $response->json();
    expect($content['status'])->toBe('failure');
    expect($content['message'])->toBe('Internal server error.');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
    expect(array_keys($content))->toEqual(['status', 'message', 'data', 'errors']);
});

it('all exception responses use exactly the four-field envelope', function () {
    $routes = [
        '/api/v1/exception-test/business-rule' => 403,
        '/api/v1/exception-test/synchronization' => 409,
        '/api/v1/exception-test/validation' => 422,
        '/api/v1/exception-test/authentication' => 401,
        '/api/v1/exception-test/authorization' => 403,
        '/api/v1/exception-test/model-not-found' => 404,
        '/api/v1/exception-test/route-not-found' => 404,
        '/api/v1/exception-test/throttle' => 429,
        '/api/v1/exception-test/unexpected' => 500,
    ];

    foreach ($routes as $path => $status) {
        $response = $this->get($path);
        $response->assertStatus($status);

        $content = $response->json();
        expect(array_keys($content))->toEqual(['status', 'message', 'data', 'errors']);
        expect($content['status'])->toBe('failure');
    }
});

it('BusinessRuleException with default values', function () {
    $e = new BusinessRuleException();

    expect($e->getMessage())->toBe('A business rule was violated.');
    expect($e->getErrorCode())->toBe(ErrorCode::INVALID_REQUEST);
    expect($e->getCode())->toBe(422);
});

it('SynchronizationException with default values', function () {
    $e = new SynchronizationException();

    expect($e->getMessage())->toBe('A synchronization error occurred.');
    expect($e->getErrorCode())->toBe(ErrorCode::SYNC_CONFLICT);
    expect($e->getCode())->toBe(422);
});

it('BusinessRuleException accepts Throwable previous', function () {
    $previous = new \RuntimeException('root cause');
    $e = new BusinessRuleException('wrapped', ErrorCode::INVALID_REQUEST, 422, $previous);

    expect($e->getPrevious())->toBe($previous);
});

it('SynchronizationException accepts Throwable previous', function () {
    $previous = new \RuntimeException('root cause');
    $e = new SynchronizationException('wrapped', ErrorCode::SYNC_CONFLICT, 422, $previous);

    expect($e->getPrevious())->toBe($previous);
});

it('directly tests AuthorizationException rendering via exception handler', function () {
    $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
    $request = Request::create('/api/v1/exception-test/authorization', 'GET');
    $request->headers->set('Accept', 'application/json');

    $e = new AuthorizationException('Forbidden.');
    $response = $handler->render($request, $e);

    expect($response->getStatusCode())->toBe(403);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});

it('directly tests ThrottleRequestsException rendering via exception handler', function () {
    $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
    $request = Request::create('/api/v1/exception-test/throttle', 'GET');
    $request->headers->set('Accept', 'application/json');

    $e = new ThrottleRequestsException();
    $response = $handler->render($request, $e);

    expect($response->getStatusCode())->toBe(429);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});
