<?php

namespace Modules\Users\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsersDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
     }

    public function rules(): array
    {
        return [];
    }
}
