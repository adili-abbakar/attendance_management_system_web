<?php

use App\Http\Requests\Api\V1\ApiRequest;
use App\Support\Api\ApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use ReflectionMethod;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;

/**
 * Convention test Form Request — not endpoint-specific.
 *
 * This class exists solely to verify that the ApiRequest base class
 * enforces the agreed validation conventions. It is not used by any
 * API route or controller.
 */
class ValidationConventionTestRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'email' => ApiRequest::REQUIRED_EMAIL_MAX_255,
            'password' => 'required|string|min:8',
            'device_uuid' => ApiRequest::REQUIRED_UUID,
            'platform' => 'required|string|in:android,ios,windows,macos,linux',
            'app_version' => ApiRequest::NULLABLE_STRING_MAX_30,
            'scope_key' => ApiRequest::SOMETIMES_STRING_MAX_100,
            'status' => 'sometimes|string|in:active,inactive,suspended',
            'tags' => ApiRequest::SOMETIMES_ARRAY,
            'tags.*' => 'sometimes|string|max:50',
            'device' => 'sometimes|array',
            'device.installation_uuid' => 'sometimes|required_with:device|uuid',
            'device.device_name' => 'sometimes|required_with:device|string|max:255',
            'device.platform' => 'sometimes|required_with:device|string|in:android,ios,windows,macos,linux',
            'device.app_version' => 'sometimes|nullable|string|max:30',
            'page' => ApiRequest::REQUIRED_PAGE,
            'per_page' => ApiRequest::REQUIRED_PER_PAGE,
        ];
    }
}

function conventionRules(): array
{
    return (new ValidationConventionTestRequest())->rules();
}

it('validates required email with max length', function () {
    $rules = conventionRules();

    $validator = Validator::make(
        ['email' => 'lecturer@uni.edu'],
        ['email' => $rules['email']]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['email' => str_repeat('a', 300) . '@example.com'],
        ['email' => $rules['email']]
    );
    expect($validator->fails())->toBeTrue();

    $validator = Validator::make(
        [],
        ['email' => $rules['email']]
    );
    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('email'))->toBeTrue();
});

it('validates password with min length', function () {
    $validator = Validator::make(
        ['password' => 'secret123'],
        ['password' => 'required|string|min:8']
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['password' => 'short'],
        ['password' => 'required|string|min:8']
    );
    expect($validator->fails())->toBeTrue();

    $validator = Validator::make(
        [],
        ['password' => 'required|string|min:8']
    );
    expect($validator->fails())->toBeTrue();
});

it('validates UUID format', function () {
    $validator = Validator::make(
        ['device_uuid' => '550e8400-e29b-41d4-a716-446655440000'],
        ['device_uuid' => ApiRequest::REQUIRED_UUID]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['device_uuid' => 'not-a-uuid'],
        ['device_uuid' => ApiRequest::REQUIRED_UUID]
    );
    expect($validator->fails())->toBeTrue();

    $validator = Validator::make(
        ['device_uuid' => ''],
        ['device_uuid' => ApiRequest::REQUIRED_UUID]
    );
    expect($validator->fails())->toBeTrue();
});

it('validates nullable UUID can be omitted', function () {
    $validator = Validator::make(
        [],
        ['device_uuid' => ApiRequest::NULLABLE_UUID]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['device_uuid' => '550e8400-e29b-41d4-a716-446655440000'],
        ['device_uuid' => ApiRequest::NULLABLE_UUID]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['device_uuid' => 'not-a-uuid'],
        ['device_uuid' => ApiRequest::NULLABLE_UUID]
    );
    expect($validator->fails())->toBeTrue();
});

it('validates enum values', function () {
    $validator = Validator::make(
        ['platform' => 'android'],
        ['platform' => 'required|string|in:android,ios,windows,macos,linux']
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['platform' => 'invalid-platform'],
        ['platform' => 'required|string|in:android,ios,windows,macos,linux']
    );
    expect($validator->fails())->toBeTrue();
});

it('validates nullable string can be omitted or null', function () {
    $validator = Validator::make(
        [],
        ['app_version' => ApiRequest::NULLABLE_STRING_MAX_30]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['app_version' => null],
        ['app_version' => ApiRequest::NULLABLE_STRING_MAX_30]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['app_version' => '1.0.0'],
        ['app_version' => ApiRequest::NULLABLE_STRING_MAX_30]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['app_version' => str_repeat('x', 31)],
        ['app_version' => ApiRequest::NULLABLE_STRING_MAX_30]
    );
    expect($validator->fails())->toBeTrue();
});

it('validates sometimes fields are optional', function () {
    $validator = Validator::make(
        [],
        ['scope_key' => ApiRequest::SOMETIMES_STRING_MAX_100]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['scope_key' => 'full'],
        ['scope_key' => ApiRequest::SOMETIMES_STRING_MAX_100]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['scope_key' => str_repeat('x', 101)],
        ['scope_key' => ApiRequest::SOMETIMES_STRING_MAX_100]
    );
    expect($validator->fails())->toBeTrue();
});

it('validates nested fields with dot notation', function () {
    $validator = Validator::make(
        [
            'device' => [
                'installation_uuid' => '550e8400-e29b-41d4-a716-446655440000',
                'device_name' => 'Pixel 7',
                'platform' => 'android',
                'app_version' => '1.0.0',
            ],
        ],
        [
            'device' => 'sometimes|array',
            'device.installation_uuid' => 'sometimes|required_with:device|uuid',
            'device.device_name' => 'sometimes|required_with:device|string|max:255',
            'device.platform' => 'sometimes|required_with:device|string|in:android,ios,windows,macos,linux',
            'device.app_version' => 'sometimes|nullable|string|max:30',
        ]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        [
            'device' => [
                'installation_uuid' => 'not-a-uuid',
            ],
        ],
        [
            'device' => 'sometimes|array',
            'device.installation_uuid' => 'sometimes|required_with:device|uuid',
        ]
    );
    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('device.installation_uuid'))->toBeTrue();
});

it('validates array fields with nested rules', function () {
    $validator = Validator::make(
        ['tags' => ['lecturer', 'science']],
        ['tags' => ApiRequest::SOMETIMES_ARRAY, 'tags.*' => 'sometimes|string|max:50']
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['tags' => [str_repeat('x', 51)]],
        ['tags' => ApiRequest::SOMETIMES_ARRAY, 'tags.*' => 'sometimes|string|max:50']
    );
    expect($validator->fails())->toBeTrue();
});

it('validates page and per_page constraints', function () {
    $validator = Validator::make(
        ['page' => 1, 'per_page' => 50],
        ['page' => ApiRequest::REQUIRED_PAGE, 'per_page' => ApiRequest::REQUIRED_PER_PAGE]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['per_page' => 501],
        ['page' => ApiRequest::REQUIRED_PAGE, 'per_page' => ApiRequest::REQUIRED_PER_PAGE]
    );
    expect($validator->fails())->toBeTrue();

    $validator = Validator::make(
        ['page' => 0],
        ['page' => ApiRequest::REQUIRED_PAGE, 'per_page' => ApiRequest::REQUIRED_PER_PAGE]
    );
    expect($validator->fails())->toBeTrue();
});

it('validates boolean fields', function () {
    $validator = Validator::make(
        ['active' => '1'],
        ['active' => ApiRequest::REQUIRED_BOOLEAN]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['active' => true],
        ['active' => ApiRequest::REQUIRED_BOOLEAN]
    );
    expect($validator->passes())->toBeTrue();

    $validator = Validator::make(
        ['active' => 'not-a-boolean'],
        ['active' => ApiRequest::REQUIRED_BOOLEAN]
    );
    expect($validator->fails())->toBeTrue();
});

it('ApiRequest failedValidation throws HttpResponseException with 422 response', function () {
    $request = new class extends ApiRequest {
        public function rules(): array { return []; }
    };

    $validator = Validator::make(
        ['email' => ''],
        ['email' => 'required|email']
    );
    $validator->fails(); // Run validation without throwing

    $method = new ReflectionMethod($request, 'failedValidation');
    $method->setAccessible(true);

    try {
        $method->invoke($request, $validator);
        expect(true)->toBeFalse();
    } catch (HttpResponseException $e) {
        $response = $e->getResponse();
        expect($response->getStatusCode())->toBe(422);

        $content = json_decode($response->getContent(), true);
        expect(array_keys($content))->toEqual(['status', 'message', 'data', 'errors']);
        expect($content['status'])->toBe('failure');
        expect($content['data'])->toBeNull();
        expect($content['message'])->toBe('The given data was invalid.');
        expect(array_key_exists('errors', $content))->toBeTrue();
    }
});

it('ApiResponse validationFailure returns HTTP 422 with four-field envelope', function () {
    $response = ApiResponse::validationFailure(
        ['email' => ['The email field is required.']],
        'Validation failed.'
    );

    expect($response->getStatusCode())->toBe(422);

    $content = json_decode($response->getContent(), true);
    expect(array_keys($content))->toEqual(['status', 'message', 'data', 'errors']);
    expect($content['status'])->toBe('failure');
    expect($content['message'])->toBe('Validation failed.');
    expect($content['data'])->toBeNull();
    expect($content['errors'])->toBe(['email' => ['The email field is required.']]);
});

it('ApiResponse validationFailure with empty errors array', function () {
    $response = ApiResponse::validationFailure();

    expect($response->getStatusCode())->toBe(422);

    $content = json_decode($response->getContent(), true);
    expect($content['errors'])->toEqual([]);
});

it('ApiRequest authorize returns true by default', function () {
    $request = new class extends ApiRequest {
        public function rules(): array { return []; }
    };

    expect($request->authorize())->toBeTrue();
});

it('ApiRequest rules is abstract', function () {
    $reflection = new ReflectionClass(ApiRequest::class);
    $method = $reflection->getMethod('rules');
    expect($method->isAbstract())->toBeTrue();
});

it('ApiRequest extends FormRequest', function () {
    $reflection = new ReflectionClass(ApiRequest::class);
    expect($reflection->isSubclassOf(Request::class))->toBeTrue();
});
