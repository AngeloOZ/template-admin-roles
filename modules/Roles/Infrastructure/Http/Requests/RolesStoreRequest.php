<?php

namespace Modules\Roles\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolesStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'displayName' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'type' => 'required|string|max:100',
            'guard_name' => 'required|string|max:100',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }

    public function messages(): array
    {
        return [
            'displayName.required' => 'El nombre legible del rol es obligatorio',
            'displayName.string' => 'El nombre legible del rol debe ser una cadena de caracteres',
            'displayName.max' => 'El nombre legible del rol no debe exceder los 255 caracteres',
            'description.required' => 'La descripción del rol es obligatoria',
            'description.string' => 'La descripción del rol debe ser una cadena de caracteres',
            'description.max' => 'La descripción del rol no debe exceder los 1000 caracteres',
            'type.required' => 'El tipo de rol es obligatorio',
            'type.string' => 'El tipo de rol debe ser una cadena de caracteres',
            'type.max' => 'El tipo de rol no debe exceder los 100 caracteres',
            'guard_name.required' => 'El nombre del guardia es obligatorio',
            'guard_name.string' => 'El nombre del guardia debe ser una cadena de caracteres',
            'guard_name.max' => 'El nombre del guardia no debe exceder los 100 caracteres',
            'permissions.required' => 'Debes seleccionar al menos un permiso',
            'permissions.min' => 'Debes seleccionar al menos un permiso',
            'permissions.*.exists' => 'El permiso seleccionado no es válido',
        ];
    }
}
