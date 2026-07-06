<?php

namespace App\Http\Requests;

use App\Models\ToolRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RejectToolRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        $request = $this->route('toolRequest');

        return $request instanceof ToolRequest
            && Gate::allows('reject', $request);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'review_notes' => is_string($this->review_notes)
                ? trim($this->review_notes) ?: null
                : $this->review_notes,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'review_notes' => ['required', 'string', 'max:1000'],
        ];
    }
}
