<?php

namespace Modules\Users\Infrastructure\Http\Requests;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class UsersStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', new StrongPassword()],
            'userType' => 'required|string',
            'phone' => 'required|string|max:20',
            'documentType' => 'required|string|in:cedula,pasaporte,ruc',
            'documentNumber' => 'required|string|max:30',
            'rol' => 'required|string|exists:roles,name',
            'profilePhotoUrl' => 'nullable|url',
            'status' => 'required|string|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'firstName.required' => 'El nombre es obligatorio',
            'firstName.max' => 'El nombre no debe exceder 255 caracteres',
            'lastName.required' => 'El apellido es obligatorio',
            'lastName.max' => 'El apellido no debe exceder 255 caracteres',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'El email debe ser válido',
            'email.unique' => 'El email ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'userType.required' => 'El tipo de usuario es obligatorio',
            'userType.in' => 'El tipo de usuario no es válido',
            'documentType.in' => 'El tipo de documento no es válido',
            'documentType.required' => 'El tipo de documento es obligatorio',
            'documentNumber.required' => 'El número de documento es obligatorio',
            'phone.required' => 'El teléfono es obligatorio',
            'status.required' => 'El estado es obligatorio',
            'status.in' => 'El estado no es válido',
            'rol.required' => 'El rol es obligatorio',
            'rol.exists' => 'El rol seleccionado no existe',
        ];
    }
}
