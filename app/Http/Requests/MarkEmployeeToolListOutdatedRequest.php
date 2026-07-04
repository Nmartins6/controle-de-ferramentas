<?php

namespace App\Http\Requests;

use App\Models\EmployeeToolList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class MarkEmployeeToolListOutdatedRequest extends FormRequest
{
    public function authorize(): bool
    {
        $list = $this->route('employeeToolList');

        return $list instanceof EmployeeToolList
            && Gate::allows('update', $list);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'review_due_at' => ['nullable', 'date'],
        ];
    }
}
