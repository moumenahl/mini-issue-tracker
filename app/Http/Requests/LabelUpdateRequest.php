<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LabelUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $labelId = $this->route('label')?->id;

        return [
            'name'  => ['sometimes', 'string', 'max:50', "unique:labels,name,{$labelId}"],
            'color' => ['nullable', 'string', 'max:20'],
        ];
    }
}
