<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\MaintenanceTeam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreMaintenanceTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', MaintenanceTeam::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'notes' => is_string($this->notes) ? trim($this->notes) ?: null : $this->notes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'manager_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', UserRole::Manager->value)
                    ->where('active', true)),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
