<?php

namespace App\Http\Requests\Api\V1;

use App\Support\Api\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class ApiRequest extends FormRequest
{
    /**
     * Common validation rule constants for consistent API validation.
     *
     * These constants ensure all Form Requests use the same rule strings
     * for common field types, preventing drift across endpoint implementations.
     */

    // String rules
    public const STRING = 'string';
    public const STRING_MAX_255 = 'string|max:255';
    public const STRING_MAX_100 = 'string|max:100';
    public const STRING_MAX_50 = 'string|max:50';
    public const STRING_MAX_30 = 'string|max:30';
    public const REQUIRED_STRING = 'required|string';
    public const REQUIRED_STRING_MAX_255 = 'required|string|max:255';
    public const REQUIRED_STRING_MAX_100 = 'required|string|max:100';
    public const REQUIRED_STRING_MAX_50 = 'required|string|max:50';
    public const REQUIRED_STRING_MAX_30 = 'required|string|max:30';
    public const NULLABLE_STRING = 'nullable|string';
    public const NULLABLE_STRING_MAX_255 = 'nullable|string|max:255';
    public const NULLABLE_STRING_MAX_100 = 'nullable|string|max:100';
    public const NULLABLE_STRING_MAX_30 = 'nullable|string|max:30';
    public const SOMETIMES_STRING = 'sometimes|string';
    public const SOMETIMES_STRING_MAX_255 = 'sometimes|string|max:255';
    public const SOMETIMES_STRING_MAX_100 = 'sometimes|string|max:100';
    public const SOMETIMES_STRING_MAX_30 = 'sometimes|string|max:30';

    // Numeric rules
    public const INTEGER = 'integer';
    public const REQUIRED_INTEGER = 'required|integer';
    public const NULLABLE_INTEGER = 'nullable|integer';
    public const SOMETIMES_INTEGER = 'sometimes|integer';
    public const REQUIRED_INTEGER_MIN_1 = 'required|integer|min:1';
    public const NULLABLE_INTEGER_MIN_1 = 'nullable|integer|min:1';
    public const REQUIRED_PAGE = 'nullable|integer|min:1';
    public const REQUIRED_PER_PAGE = 'nullable|integer|min:1|max:500';

    // Boolean rules
    public const BOOLEAN = 'boolean';
    public const REQUIRED_BOOLEAN = 'required|boolean';
    public const NULLABLE_BOOLEAN = 'nullable|boolean';

    // UUID rules
    public const UUID = 'uuid';
    public const REQUIRED_UUID = 'required|uuid';
    public const NULLABLE_UUID = 'nullable|uuid';
    public const SOMETIMES_UUID = 'sometimes|uuid';

    // Date rules
    public const DATE = 'date';
    public const REQUIRED_DATE = 'required|date';
    public const NULLABLE_DATE = 'nullable|date';
    public const SOMETIMES_DATE = 'sometimes|date';

    // Email rules
    public const EMAIL = 'email';
    public const REQUIRED_EMAIL = 'required|email';
    public const REQUIRED_EMAIL_MAX_255 = 'required|email|max:255';
    public const NULLABLE_EMAIL = 'nullable|email';

    // Array rules
    public const ARRAY = 'array';
    public const REQUIRED_ARRAY = 'required|array';
    public const REQUIRED_ARRAY_MIN_1 = 'required|array|min:1';
    public const NULLABLE_ARRAY = 'nullable|array';
    public const SOMETIMES_ARRAY = 'sometimes|array';

    // Existence rules
    public const EXISTS_UUID = 'exists';
    public const REQUIRED_EXISTS_UUID = 'required|uuid|exists';

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Handle a failed validation attempt.
     *
     * Formats validation errors into the standard 4-field API envelope.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        $errors = $validator->errors()->toArray();

        throw new HttpResponseException(
            ApiResponse::validationFailure(
                $errors,
                'The given data was invalid.'
            )
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    abstract public function rules(): array;
}
