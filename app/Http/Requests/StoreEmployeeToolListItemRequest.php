<?php

namespace App\Http\Requests;

use App\Enums\EmployeeToolListItemCondition;
use App\Models\EmployeeToolList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreEmployeeToolListItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $list = $this->route('employeeToolList');

        return $list instanceof EmployeeToolList
            && Gate::allows('update', $list);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var EmployeeToolList $list */
        $list = $this->route('employeeToolList');

        return [
            'tool_type_id' => [
                'required',
                'integer',
                Rule::exists('tool_types', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                Rule::unique('employee_tool_list_items', 'tool_type_id')
                    ->where(fn ($query) => $query
                        ->where('employee_tool_list_id', $list->id)
                        ->whereNull('deleted_at')),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'condition' => ['required', 'string', Rule::in(EmployeeToolListItemCondition::values())],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
