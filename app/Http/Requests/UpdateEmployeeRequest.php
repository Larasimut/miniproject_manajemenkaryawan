<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id ?? $this->route('employee');

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required','email',
                Rule::unique('employees', 'email')->ignore($employeeId),
            ],
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'department_id' => 'required|exists:departments,id',
        ];
    }
}
