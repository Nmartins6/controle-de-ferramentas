<?php

namespace App\Http\Requests;

use App\Models\StandardToolKit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreStandardToolKitItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kit = $this->route('standardToolKit');

        return $kit instanceof StandardToolKit
            && Gate::allows('update', $kit);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
        ];

        if ($this->has('required')) {
            $data['required'] = $this->boolean('required');
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var StandardToolKit $kit */
        $kit = $this->route('standardToolKit');

        return [
            'tool_type_id' => [
                'required',
                'integer',
                Rule::exists('tool_types', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                Rule::unique('standard_tool_kit_items', 'tool_type_id')
                    ->where(fn ($query) => $query->where('standard_tool_kit_id', $kit->id)),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'required' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
