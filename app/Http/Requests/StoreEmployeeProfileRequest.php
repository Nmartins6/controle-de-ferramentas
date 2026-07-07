<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreEmployeeProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', EmployeeProfile::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'user_id' => $this->filled('user_id') ? $this->input('user_id') : null,
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'email' => is_string($this->email) ? mb_strtolower(trim($this->email)) : $this->email,
            'tool_code' => is_string($this->tool_code) ? mb_strtoupper(trim($this->tool_code)) : $this->tool_code,
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', UserRole::Maintainer->value)),
                Rule::unique('employee_profiles', 'user_id'),
            ],
            'name' => ['required_without:user_id', 'nullable', 'string', 'max:255'],
            'email' => ['required_without:user_id', 'nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required_without:user_id', 'nullable', 'confirmed', Password::defaults()],
            'position_id' => [
                'required',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
            ],
            'maintenance_team_id' => [
                'required',
                'integer',
                Rule::exists('maintenance_teams', 'id')->where(fn ($query) => $query
                    ->where('active', true)
                    ->whereNull('deleted_at')),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $team = MaintenanceTeam::query()->find($value);

                    if (! $team instanceof MaintenanceTeam) {
                        return;
                    }

                    if ($this->user()?->isAdmin()) {
                        return;
                    }

                    if ($this->user()?->isManager() && $team->manager_user_id === $this->user()?->id) {
                        return;
                    }

                    $fail('Gestor pode vincular manutentor apenas a propria equipe.');
                },
            ],
            'tool_code' => ['required', 'string', 'max:50', Rule::unique('employee_profiles', 'tool_code')],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
