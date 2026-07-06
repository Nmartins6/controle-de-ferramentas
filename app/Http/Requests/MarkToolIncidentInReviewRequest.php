<?php

namespace App\Http\Requests;

use App\Models\ToolIncident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class MarkToolIncidentInReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $incident = $this->route('toolIncident');

        return $incident instanceof ToolIncident
            && Gate::allows('markInReview', $incident);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
