<?php

namespace App\Http\Requests;

use App\Models\StandardToolKit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreStandardToolKitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', StandardToolKit::class);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
        ];

        if ($this->has('is_primary')) {
            $data['is_primary'] = $this->boolean('is_primary');
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'position_id' => [
                'required',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('standard_tool_kits', 'name')
                    ->where(fn ($query) => $query->where('position_id', $this->input('position_id'))),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_primary' => ['sometimes', 'boolean'],
        ];
    }
}
