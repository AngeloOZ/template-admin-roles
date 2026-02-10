<?php

namespace Modules\Auth\Infrastructure\Http\Requests;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PasswordRecoveryApiResetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'string', 'size:4', 'regex:/^\d{4}$/'],
            'password' => ['required', 'string', new StrongPassword()],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El correo electrónico del usuario es requerido',
            'email.email' => 'El correo electrónico no tiene un formato válido',
            'email.max' => 'El correo electrónico no puede exceder 255 caracteres',
            'code.required' => 'El código OTP es requerido',
            'code.size' => 'El código OTP debe ser de exactamente 4 dígitos',
            'code.regex' => 'El código OTP debe contener solo números',
            'password.required' => 'La contraseña es obligatoria',
        ];
    }

    public function authorize(): bool
    {
        return true;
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
