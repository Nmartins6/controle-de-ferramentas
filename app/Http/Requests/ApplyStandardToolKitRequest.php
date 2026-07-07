<?php

namespace App\Http\Requests;

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ApplyStandardToolKitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', EmployeeToolList::class);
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

                    if ($this->user() && ! $employee->isVisibleTo($this->user())) {
                        $fail('Usuario nao pode aplicar lista padrao para este manutentor.');

                        return;
                    }

                    $hasPrimaryStandardKit = $employee->position
                        ->standardToolKits()
                        ->active()
                        ->primary()
                        ->exists();

                    if (! $hasPrimaryStandardKit) {
                        $fail('Nao existe lista padrao principal ativa para o cargo deste manutentor.');
                    }
                },
            ],
        ];
    }
}
