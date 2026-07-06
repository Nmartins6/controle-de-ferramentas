<?php

namespace App\Http\Requests;

use App\Models\ToolDelivery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RefuseToolDeliveryReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        $delivery = $this->route('toolDelivery');

        return $delivery instanceof ToolDelivery
            && Gate::allows('refuse', $delivery);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'refusal_reason' => is_string($this->refusal_reason)
                ? trim($this->refusal_reason) ?: null
                : $this->refusal_reason,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'refusal_reason' => ['required', 'string', 'max:1000'],
        ];
    }
}
