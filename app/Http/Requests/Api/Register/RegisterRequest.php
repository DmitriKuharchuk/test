<?php

namespace App\Http\Requests\Api\Register;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|same:confirm_password',
            'confirm_password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => "Поле «Имя» обязательно для заполнения.",
            'name.string'    => "Поле «Имя» должно быть строкой.",
            'name.max'       => "Поле «Имя» не должно превышать 255 символов.",

            'email.required' => "Поле «E-mail» обязательно для заполнения.",
            'email.string'   => "Поле «E-mail» должно быть строкой.",
            'email.email'    => "Введите корректный адрес электронной почты.",
            'email.max'      => "Поле «E-mail» не должно превышать 255 символов.",
            'email.unique'   => "Такой адрес электронной почты уже зарегистрирован.",

            'password.required'  => "Поле «Пароль» обязательно для заполнения.",
            'password.string'    => "Поле «Пароль» должно быть строкой.",
            'password.min'       => "Пароль должен содержать минимум 6 символов.",
            'password.confirmed' => "Пароль и подтверждение не совпадают.",
        ];
    }

}
