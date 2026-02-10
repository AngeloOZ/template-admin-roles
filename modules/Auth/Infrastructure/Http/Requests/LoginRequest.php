<?php

namespace Modules\Auth\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El email es obligatorio',
            'email.email' => 'El email debe ser una dirección válida',
            'password.required' => 'La contraseña es obligatoria',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errores = collect($validator->errors())
            ->undot()
            ->toArray();

        throw new HttpResponseException(response()
            ->json([
                'status' => 422,
                'message' => 'Hubo un error de validación',
                'errors' =>  $errores
            ], 422));
    }
}
