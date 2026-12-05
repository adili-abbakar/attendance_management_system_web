<?php

use App\Support\Api\ApiResponse;

it('returns a success response with the four-field envelope', function () {
    $response = ApiResponse::success(['id' => 1], 'Created.');

    expect($response->getStatusCode())->toBe(200);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('success');
    expect($content['message'])->toBe('Created.');
    expect($content['data'])->toBe(['id' => 1]);
    expect($content['errors'])->toBeNull();
});

it('returns a created response with HTTP 201', function () {
    $response = ApiResponse::created(['uuid' => 'abc-123']);

    expect($response->getStatusCode())->toBe(201);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('success');
    expect($content['data']['uuid'])->toBe('abc-123');
    expect($content['errors'])->toBeNull();
});

it('returns a failure response with null data', function () {
    $response = ApiResponse::failure('Invalid input.', ['code' => 'INVALID_REQUEST']);

    expect($response->getStatusCode())->toBe(400);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
    expect($content['message'])->toBe('Invalid input.');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBe(['code' => 'INVALID_REQUEST']);
});

it('returns a partial response with status partial', function () {
    $response = ApiResponse::partial(
        ['successful' => [['uuid' => 'rec-1', 'status' => 'created']]],
        [['uuid' => 'rec-9', 'code' => 'DUPLICATE_RECORD']],
        '8 of 10 attendance records were processed successfully.'
    );

    expect($response->getStatusCode())->toBe(200);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('partial');
    expect($content['data']['successful'][0]['uuid'])->toBe('rec-1');
    expect($content['errors'][0]['code'])->toBe('DUPLICATE_RECORD');
});

it('returns unauthenticated with HTTP 401', function () {
    $response = ApiResponse::unauthenticated();

    expect($response->getStatusCode())->toBe(401);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
});

it('returns forbidden with HTTP 403', function () {
    $response = ApiResponse::forbidden();

    expect($response->getStatusCode())->toBe(403);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
});

it('returns not found with HTTP 404', function () {
    $response = ApiResponse::notFound();

    expect($response->getStatusCode())->toBe(404);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
});

it('returns validation failure with HTTP 422', function () {
    $response = ApiResponse::validationFailure(
        ['email' => ['The email field is required.']],
        'Validation failed.'
    );

    expect($response->getStatusCode())->toBe(422);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
    expect($content['errors']['email'][0])->toBe('The email field is required.');
});

it('returns conflict with HTTP 409', function () {
    $response = ApiResponse::conflict('Duplicate record.', ['code' => 'DUPLICATE_RECORD']);

    expect($response->getStatusCode())->toBe(409);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
});

it('returns too many requests with HTTP 429', function () {
    $response = ApiResponse::tooManyRequests();

    expect($response->getStatusCode())->toBe(429);
});

it('returns server error with HTTP 500', function () {
    $response = ApiResponse::serverError();

    expect($response->getStatusCode())->toBe(500);
    $content = json_decode($response->getContent(), true);
    expect($content['status'])->toBe('failure');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBeNull();
});
