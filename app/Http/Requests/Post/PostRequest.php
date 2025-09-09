<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        return [
            'body' => 'required|string|max:1000',
            'status' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'body.required'  => 'Поле «Текст» обязательно для заполнения.',
            'body.string'    => 'Текст должен быть строкой.',
            'body.max'       => 'Текст не должен превышать 1000 символов.',

            'status.boolean' => 'Поле «Статус» должно быть 0 или 1.',
        ];
    }
}
