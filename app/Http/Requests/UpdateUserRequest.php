<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')->id; // المستخدم اللي بيتم تعديله
        $currentUser = auth()->user();

        $rules = [
            'name' => 'sometimes|string|max:100',
            'email' => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($userId)],
        ];

        // لو الأدمن، يسمح برول
        if ($currentUser->hasRole('admin')) {
            $rules['role'] = ['sometimes', Rule::in(['project_manager', 'team_leader', 'member'])];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'role.in' => 'The selected role is invalid or you do not have permission to assign it.',
        ];
    }
}
