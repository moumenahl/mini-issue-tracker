<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
         return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'               => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'code'               => ['nullable', 'string'],
            'status'             => ['nullable', 'in:active,archived'], // حسب الحالات اللي بتدعميها
            // 'due_date'           => ['nullable', 'date', 'after_or_equal:today'],
            // 'created_by_user_id' => ['required', 'exists:users,id'],
        ];
    }

    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
    throw new \Illuminate\Validation\ValidationException($validator, response()->json([
        'errors' => $validator->errors()
    ], 422));
}
}
