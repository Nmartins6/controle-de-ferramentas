<?php

namespace App\Http\Requests;

use App\Models\ToolCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateToolCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('toolCategory');

        return $category instanceof ToolCategory
            && Gate::allows('update', $category);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
        ];

        if ($this->has('active')) {
            $data['active'] = $this->boolean('active');
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ToolCategory $category */
        $category = $this->route('toolCategory');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tool_categories', 'name')->ignore($category),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'active' => ['sometimes', 'boolean'],
        ];
    }
}
