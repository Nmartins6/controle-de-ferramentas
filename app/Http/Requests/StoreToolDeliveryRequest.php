<?php

namespace App\Http\Requests;

use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\ToolDelivery;
use App\Models\ToolRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreToolDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', ToolDelivery::class);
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

        $this->merge([
            'tool_request_id' => blank($this->input('tool_request_id')) ? null : $this->input('tool_request_id'),
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
            'items' => $items,
        ]);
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
            ],
            'tool_request_id' => [
                'nullable',
                'integer',
                Rule::exists('tool_requests', 'id')->whereNull('deleted_at'),
            ],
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
            $this->validateEmployeeScope($validator);
            $this->validateUniqueToolTypes($validator);
            $this->validateLinkedRequest($validator);
        });
    }

    private function validateEmployeeScope(Validator $validator): void
    {
        $employee = EmployeeProfile::query()->find($this->input('employee_profile_id'));

        if (! $employee instanceof EmployeeProfile || ! $this->user()) {
            return;
        }

        if ($employee->isVisibleTo($this->user())) {
            return;
        }

        $validator->errors()->add(
            'employee_profile_id',
            'Usuario nao pode registrar entrega para este manutentor.',
        );
    }

    private function validateUniqueToolTypes(Validator $validator): void
    {
        $toolTypeIds = collect($this->input('items', []))
            ->pluck('tool_type_id')
            ->filter(fn (mixed $id): bool => filled($id));

        if ($toolTypeIds->count() === $toolTypeIds->unique()->count()) {
            return;
        }

        $validator->errors()->add(
            'items',
            'O mesmo tipo de ferramenta nao pode aparecer mais de uma vez na entrega.',
        );
    }

    private function validateLinkedRequest(Validator $validator): void
    {
        $toolRequestId = $this->input('tool_request_id');

        if (blank($toolRequestId)) {
            return;
        }

        $toolRequest = ToolRequest::query()
            ->with('items')
            ->find($toolRequestId);

        if (! $toolRequest instanceof ToolRequest) {
            return;
        }

        if ($toolRequest->status !== ToolRequestStatus::Approved->value) {
            $validator->errors()->add(
                'tool_request_id',
                'A entrega so pode ser criada a partir de uma requisicao aprovada.',
            );
        }

        $employee = EmployeeProfile::query()->find($this->input('employee_profile_id'));

        if ($employee instanceof EmployeeProfile && $toolRequest->employee_profile_id !== $employee->id) {
            $validator->errors()->add(
                'employee_profile_id',
                'A entrega deve pertencer ao mesmo manutentor da requisicao.',
            );
        }

        $this->validateLinkedRequestItems($validator, $toolRequest);
    }

    private function validateLinkedRequestItems(Validator $validator, ToolRequest $toolRequest): void
    {
        $requestedItems = $toolRequest->items->keyBy('tool_type_id');

        foreach ($this->input('items', []) as $index => $item) {
            $toolTypeId = $item['tool_type_id'] ?? null;
            $quantity = $item['quantity'] ?? null;

            if (blank($toolTypeId) || blank($quantity)) {
                continue;
            }

            $requestedItem = $requestedItems->get((int) $toolTypeId);

            if ($requestedItem === null) {
                $validator->errors()->add(
                    "items.{$index}.tool_type_id",
                    'A ferramenta entregue deve existir na requisicao aprovada.',
                );

                continue;
            }

            if ((float) $quantity > (float) $requestedItem->quantity) {
                $validator->errors()->add(
                    "items.{$index}.quantity",
                    'A quantidade entregue nao pode ser maior que a quantidade solicitada.',
                );
            }
        }
    }
}
