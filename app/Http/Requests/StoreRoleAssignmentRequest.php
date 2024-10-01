<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_ids' => ['required', 'array'], // Allow array of user_ids
            'user_ids.*' => ['exists:users,id'], // Ensure each user exists
            
            'roles' => ['required', 'array'], // Accept single or multiple roles
            'roles.*' => ['exists:roles,name'], // Validate that roles exist in the roles table

            'valid_from' => ['required_if:apply_same_time_constraints,true', 'date'],
            'valid_till' => ['required_if:apply_same_time_constraints,true', 'date', 'after_or_equal:valid_from'],
            'daily_start_time' => ['nullable', 'date_format:H:i'],
            'daily_end_time' => ['nullable', 'date_format:H:i', 'after:daily_start_time'],
            
            // Array validation for role-specific times
            'role_time_constraints' => ['nullable', 'array'],
            'role_time_constraints.*.valid_from' => ['nullable', 'date'],
            'role_time_constraints.*.valid_till' => ['nullable', 'date', 'after_or_equal:role_time_constraints.*.valid_from'],
            'role_time_constraints.*.daily_start_time' => ['nullable', 'date_format:H:i'],
            'role_time_constraints.*.daily_end_time' => ['nullable', 'date_format:H:i', 'after:role_time_constraints.*.daily_start_time'],
            
            'apply_same_time_constraints' => ['boolean'], // Checkbox to apply same time constraints to all roles
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'valid_till.after' => 'The valid until date must be after the valid from date.',
            'daily_end_time.after' => 'The daily end time must be after the daily start time.',
        ];
    }
}
