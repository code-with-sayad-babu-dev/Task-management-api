<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Since authorization is handled in the controller (to check task ownership), we return true here.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // We assume any authenticated user can create a new task
        return auth()->check(); 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            // Status is optional when creating, but must be one of the allowed values if provided
            'status' => ['nullable', Rule::in(['pending', 'in-progress', 'completed'])],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
