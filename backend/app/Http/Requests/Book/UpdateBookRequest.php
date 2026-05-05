<?php

namespace App\Http\Requests\Book;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'          => 'sometimes|required|string|max:255',
            'isbn'           => 'sometimes|nullable|string|max:20|unique:books,isbn,' . $this->route('book')->id,
            'description'    => 'sometimes|nullable|string',
            'price'          => 'sometimes|required|numeric|min:0',
            'stock'          => 'sometimes|required|integer|min:0',
            'published_date' => 'sometimes|nullable|date',
            'genre'          => 'sometimes|nullable|string|max:100',
            'language'       => 'sometimes|nullable|string|max:50',
            'pages'          => 'sometimes|nullable|integer|min:1',
            'author_id'      => 'sometimes|required|exists:authors,id',
            'publisher_id'   => 'sometimes|required|exists:publishers,id',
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
