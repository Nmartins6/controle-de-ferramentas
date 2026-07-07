<?php

namespace App\Http\Requests;

use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateEmployeeProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $employee = $this->route('employee');

        return $employee instanceof EmployeeProfile
            && Gate::allows('update', $employee);
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
        ];

        if ($this->has('active')) {
            $data['active'] = $this->boolean('active');
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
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
            'active' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'tool_code' => ['prohibited'],
        ];
    }
}
