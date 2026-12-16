<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string($this->full_name) ? trim($this->full_name) : $this->full_name,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
            'phone' => is_string($this->phone) ? trim($this->phone) : $this->phone,
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('employees', 'email')->ignore($this->route('employee')),
            ],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^\+?[0-9\s\-().]+$/'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'gender' => ['required', Rule::in(array_keys(Employee::GENDERS))],
            'address' => ['required', 'string', 'max:500'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'date_of_birth' => 'date of birth',
            'department_id' => 'department',
            'profile_photo' => 'profile photo',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone number may only contain digits, spaces, dashes, parentheses and a leading +.',
            'date_of_birth.before' => 'The date of birth must be in the past.',
            'profile_photo.max' => 'The profile photo may not be larger than 2 MB.',
        ];
    }
}
