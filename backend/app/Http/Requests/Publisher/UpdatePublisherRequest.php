<?php

namespace App\Http\Requests\Publisher;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'sometimes|required|string|max:255',
            'email'            => 'sometimes|nullable|email|unique:publishers,email,' . $this->route('publisher')->id,
            'phone'            => 'sometimes|nullable|string|max:20',
            'address'          => 'sometimes|nullable|string',
            'website'          => 'sometimes|nullable|url|max:255',
            'established_year' => 'sometimes|nullable|integer|min:1000|max:' . date('Y'),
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
