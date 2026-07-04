<?php

namespace App\Http\Requests;

use App\Models\StandardToolKit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateStandardToolKitRequest extends FormRequest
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
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
        ];

        if ($this->has('active')) {
            $data['active'] = $this->boolean('active');
        }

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
        /** @var StandardToolKit $kit */
        $kit = $this->route('standardToolKit');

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
                    ->where(fn ($query) => $query->where('position_id', $this->input('position_id')))
                    ->ignore($kit),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'active' => ['sometimes', 'boolean'],
            'is_primary' => ['sometimes', 'boolean'],
        ];
    }
}
