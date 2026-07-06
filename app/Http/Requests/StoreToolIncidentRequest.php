<?php

namespace App\Http\Requests;

use App\Enums\Permission;
use App\Enums\ToolIncidentType;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolListItem;
use App\Models\ToolIncident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreToolIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', ToolIncident::class);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'tool_type_id' => blank($this->input('tool_type_id')) ? null : $this->input('tool_type_id'),
            'employee_tool_list_item_id' => blank($this->input('employee_tool_list_item_id')) ? null : $this->input('employee_tool_list_item_id'),
            'description' => is_string($this->description) ? trim($this->description) ?: null : $this->description,
        ];

        if (
            ! $this->user()?->hasPermission(Permission::ManageIncidents)
            && blank($this->input('employee_profile_id'))
            && $this->user()?->employeeProfile
        ) {
            $data['employee_profile_id'] = $this->user()->employeeProfile->id;
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'employee_profile_id' => [
                'required',
                'integer',
                Rule::exists('employee_profiles', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $employee = EmployeeProfile::query()->find($value);

                    if (! $employee instanceof EmployeeProfile) {
                        return;
                    }

                    if ($this->user()?->hasPermission(Permission::ManageIncidents)) {
                        return;
                    }

                    if ($employee->user_id === $this->user()?->id) {
                        return;
                    }

                    $fail('Manutentor pode criar ocorrencia apenas para si mesmo.');
                },
            ],
            'tool_type_id' => [
                'nullable',
                'integer',
                Rule::exists('tool_types', 'id')->whereNull('deleted_at'),
            ],
            'employee_tool_list_item_id' => [
                'nullable',
                'integer',
                Rule::exists('employee_tool_list_items', 'id')->whereNull('deleted_at'),
            ],
            'type' => ['required', 'string', Rule::in(ToolIncidentType::values())],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $listItemId = $this->input('employee_tool_list_item_id');

            if (blank($listItemId)) {
                return;
            }

            $listItem = EmployeeToolListItem::query()
                ->with('employeeToolList')
                ->find($listItemId);

            if (! $listItem instanceof EmployeeToolListItem) {
                return;
            }

            if ((int) $listItem->employeeToolList->employee_profile_id !== (int) $this->input('employee_profile_id')) {
                $validator->errors()->add(
                    'employee_tool_list_item_id',
                    'O item informado deve pertencer ao mesmo manutentor da ocorrencia.',
                );
            }

            $toolTypeId = $this->input('tool_type_id');

            if (filled($toolTypeId) && (int) $listItem->tool_type_id !== (int) $toolTypeId) {
                $validator->errors()->add(
                    'tool_type_id',
                    'O tipo de ferramenta deve ser o mesmo do item da lista individual.',
                );
            }
        });
    }
}
