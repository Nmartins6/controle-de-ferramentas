<?php

namespace App\Http\Requests;

use App\Enums\Permission;
use App\Enums\ToolRequestReason;
use App\Models\EmployeeProfile;
use App\Models\ToolRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreToolRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', ToolRequest::class);
    }

    protected function prepareForValidation(): void
    {
        $items = collect($this->input('items', []))
            ->map(function (mixed $item): array {
                $item = is_array($item) ? $item : [];

                return [
                    'tool_type_id' => $item['tool_type_id'] ?? null,
                    'quantity' => $item['quantity'] ?? null,
                    'notes' => isset($item['notes']) && is_string($item['notes'])
                        ? trim($item['notes']) ?: null
                        : ($item['notes'] ?? null),
                ];
            })
            ->all();

        $data = [
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
            'items' => $items,
        ];

        if (
            ! $this->user()?->hasPermission(Permission::ManageRequests)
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

                    if ($this->user()?->hasPermission(Permission::ManageRequests)) {
                        return;
                    }

                    if ($employee->user_id === $this->user()?->id) {
                        return;
                    }

                    $fail('Manutentor pode criar requisicao apenas para si mesmo.');
                },
            ],
            'reason' => ['required', 'string', Rule::in(ToolRequestReason::values())],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.tool_type_id' => [
                'required',
                'integer',
                Rule::exists('tool_types', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $toolTypeIds = collect($this->input('items', []))
                ->pluck('tool_type_id')
                ->filter(fn (mixed $id): bool => filled($id));

            if ($toolTypeIds->count() === $toolTypeIds->unique()->count()) {
                return;
            }

            $validator->errors()->add(
                'items',
                'O mesmo tipo de ferramenta nao pode aparecer mais de uma vez na requisicao.',
            );
        });
    }
}
