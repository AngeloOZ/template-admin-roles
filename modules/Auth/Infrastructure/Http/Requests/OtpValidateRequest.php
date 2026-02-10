<?php

namespace Modules\Auth\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class OtpValidateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'string', 'size:4', 'regex:/^\d{4}$/'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'email.required' => 'El correo electrónico del usuario es requerido',
            'email.email' => 'El correo electrónico no tiene un formato válido',
            'email.max' => 'El correo electrónico no puede exceder 255 caracteres',
            'code.required' => 'El código OTP es requerido',
            'code.size' => 'El código OTP debe ser de exactamente 4 dígitos',
            'code.regex' => 'El código OTP debe contener solo números',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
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
