<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssueUpdateRequest extends FormRequest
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
        $issueId = $this->route('issue')?->id; // To ignore unique constraint on same issue code

        return [
            'project_id'  => ['sometimes', 'exists:projects,id'],
            'title'       => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['sometimes', 'in:open,in_progress,resolved,closed'],
            'priority'    => ['sometimes', 'in:low,medium,high'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'code'        => ['nullable', 'string', 'max:50', "unique:issues,code,{$issueId}"],
        ];
    }
}
