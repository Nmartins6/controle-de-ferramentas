<?php

namespace App\Http\Requests;

use App\Models\ToolCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreToolCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', ToolCategory::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('tool_categories', 'name')],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
