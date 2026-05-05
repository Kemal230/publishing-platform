<?php

namespace App\Http\Requests\Publisher;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|unique:publishers,email',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'website'          => 'nullable|url|max:255',
            'established_year' => 'nullable|integer|min:1000|max:' . date('Y'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => false,
            'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
