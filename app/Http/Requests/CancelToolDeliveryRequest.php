<?php

namespace App\Http\Requests;

use App\Models\ToolDelivery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class CancelToolDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $delivery = $this->route('toolDelivery');

        return $delivery instanceof ToolDelivery
            && Gate::allows('cancel', $delivery);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
