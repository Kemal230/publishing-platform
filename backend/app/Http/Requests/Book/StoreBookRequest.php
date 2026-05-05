<?php

namespace App\Http\Requests\Book;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'published_date' => 'nullable|date',
            'genre'          => 'nullable|string|max:100',
            'language'       => 'nullable|string|max:50',
            'pages'          => 'nullable|integer|min:1',
            'author_id'      => 'required|exists:authors,id',
            'publisher_id'   => 'required|exists:publishers,id',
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
