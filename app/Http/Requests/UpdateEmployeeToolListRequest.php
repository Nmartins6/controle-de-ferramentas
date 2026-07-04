<?php

namespace App\Http\Requests;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeToolList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateEmployeeToolListRequest extends FormRequest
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
        return [
            'status' => ['required', 'string', Rule::in(EmployeeToolListStatus::values())],
            'review_due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
