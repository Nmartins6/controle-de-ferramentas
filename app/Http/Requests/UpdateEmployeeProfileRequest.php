<?php

namespace App\Http\Requests;

use App\Models\EmployeeProfile;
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
            'active' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'tool_code' => ['prohibited'],
        ];
    }
}
