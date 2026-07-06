<?php

namespace App\Http\Controllers;

use App\Application\ToolLists\GenerateEmployeeToolListPdfAction;
use App\Models\EmployeeToolList;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class EmployeeToolListPdfController extends Controller
{
    public function __invoke(
        EmployeeToolList $employeeToolList,
        GenerateEmployeeToolListPdfAction $action,
    ): Response {
        Gate::authorize('generatePdf', $employeeToolList);

        $pdf = $action->execute($employeeToolList);

        return response($pdf['content'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $pdf['filename']),
        ]);
    }
}
