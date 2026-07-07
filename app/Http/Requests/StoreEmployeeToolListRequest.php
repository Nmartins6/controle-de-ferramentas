<?php

namespace App\Http\Requests;

use App\Models\EmployeeToolList;
use App\Models\EmployeeProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreEmployeeToolListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', EmployeeToolList::class);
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
            'employee_profile_id' => [
                'required',
                'integer',
                Rule::exists('employee_profiles', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $employee = EmployeeProfile::query()->find($value);

                    if ($employee instanceof EmployeeProfile && $this->user() && ! $employee->isVisibleTo($this->user())) {
                        $fail('Usuario nao pode criar lista para este manutentor.');

                        return;
                    }

                    $alreadyHasActiveList = EmployeeToolList::query()
                        ->active()
                        ->where('employee_profile_id', $value)
                        ->exists();

                    if ($alreadyHasActiveList) {
                        $fail('Este manutentor ja possui uma lista individual ativa.');
                    }
                },
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
