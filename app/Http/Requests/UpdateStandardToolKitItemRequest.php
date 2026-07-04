<?php

namespace App\Http\Requests;

use App\Models\StandardToolKit;
use App\Models\StandardToolKitItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateStandardToolKitItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kit = $this->route('standardToolKit');
        $item = $this->route('item');

        return $kit instanceof StandardToolKit
            && $item instanceof StandardToolKitItem
            && $item->standard_tool_kit_id === $kit->id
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

        /** @var StandardToolKitItem $item */
        $item = $this->route('item');

        return [
            'tool_type_id' => [
                'required',
                'integer',
                Rule::exists('tool_types', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                Rule::unique('standard_tool_kit_items', 'tool_type_id')
                    ->where(fn ($query) => $query->where('standard_tool_kit_id', $kit->id))
                    ->ignore($item),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'required' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
