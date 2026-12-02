<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderTasksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'tasks' => ['required', 'array'],
            'tasks.*' => ['integer', 'distinct', 'exists:tasks,id'],
        ];
    }
}
