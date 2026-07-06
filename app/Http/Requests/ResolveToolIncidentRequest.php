<?php

namespace App\Http\Requests;

use App\Models\ToolIncident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ResolveToolIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $incident = $this->route('toolIncident');

        return $incident instanceof ToolIncident
            && Gate::allows('resolve', $incident);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'resolution_notes' => is_string($this->resolution_notes)
                ? trim($this->resolution_notes) ?: null
                : $this->resolution_notes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'resolution_notes' => ['required', 'string', 'max:2000'],
        ];
    }
}
