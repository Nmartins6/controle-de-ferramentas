<?php

namespace App\Http\Requests;

use App\Models\ToolCategory;
use App\Models\ToolType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateToolTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $toolType = $this->route('toolType');

        return $toolType instanceof ToolType
            && Gate::allows('update', $toolType);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
            'unit' => is_string($this->unit) ? trim($this->unit) ?: 'un' : $this->unit,
            'purchase_url' => is_string($this->purchase_url) ? trim($this->purchase_url) ?: null : $this->purchase_url,
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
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
        /** @var ToolType $toolType */
        $toolType = $this->route('toolType');

        return [
            'tool_category_id' => [
                'required',
                'integer',
                Rule::exists('tool_categories', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tool_types', 'name')
                    ->where(fn ($query) => $query->where('tool_category_id', $this->input('tool_category_id')))
                    ->ignore($toolType),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'unit' => ['nullable', 'string', 'max:20'],
            'active' => ['sometimes', 'boolean'],
            'purchase_url' => ['nullable', 'url', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
