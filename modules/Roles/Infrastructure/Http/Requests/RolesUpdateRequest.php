<?php

namespace Modules\Roles\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolesUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('id');

        return [
            'displayName' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }

    public function messages(): array
    {
        return [
            'displayName.required' => __('validation.required', ['attribute' => 'El nombre legible']),
            'displayName.max' => __('validation.max.string', ['attribute' => 'El nombre legible', 'max' => 255]),
            'description.required' => __('validation.required', ['attribute' => 'La descripción']),
            'description.max' => __('validation.max.string', ['attribute' => 'La descripción', 'max' => 1000]),
            'permissions.required' => __('messages.roles.permissions_required'),
            'permissions.array' => 'Los permisos deben ser un array',
            'permissions.min' => __('messages.roles.permissions_required'),
            'permissions.*.exists' => 'Uno o más permisos no existen',
        ];
    }
}
