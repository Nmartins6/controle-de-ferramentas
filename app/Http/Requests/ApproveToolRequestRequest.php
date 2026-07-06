<?php

namespace App\Http\Requests;

use App\Models\ToolRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ApproveToolRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        $request = $this->route('toolRequest');

        return $request instanceof ToolRequest
            && Gate::allows('approve', $request);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
