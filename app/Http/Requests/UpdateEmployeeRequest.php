<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'sometimes|string|max:255',
            'email'       => 'sometimes|email|unique:employees,email,' . $this->route('employee')->id,
            'salary'      => 'sometimes|numeric|min:0',
            'position_id' => 'sometimes|exists:positions,id',
            'manager_id'  => 'nullable|exists:employees,id',
            'is_founder'  => 'sometimes|boolean',
        ];
    }
}