<?php

namespace App\Application\ToolLists;

use App\Models\EmployeeToolList;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

final class GenerateEmployeeToolListPdfAction
{
    /**
     * @return array{content: string, filename: string}
     */
    public function execute(EmployeeToolList $list): array
    {
        $list = $this->loadForPdf($list);
        $issuedAt = now();

        $pdf = Pdf::loadView('pdf.employee-tool-list', [
            'list' => $list,
            'issuedAt' => $issuedAt,
        ])->setPaper('a4');

        return [
            'content' => $pdf->output(),
            'filename' => $this->filename($list, $issuedAt),
        ];
    }

    private function loadForPdf(EmployeeToolList $list): EmployeeToolList
    {
        $list->load([
            'employeeProfile.user',
            'employeeProfile.position',
            'items.toolType.category',
        ]);

        $orderedItems = $list->items
            ->sortBy(fn ($item): string => sprintf(
                '%s|%s',
                $item->toolType->category->name,
                $item->toolType->name,
            ))
            ->values();

        $list->setRelation('items', $orderedItems);

        return $list;
    }

    private function filename(EmployeeToolList $list, Carbon $issuedAt): string
    {
        $toolCode = str($list->employeeProfile->tool_code)
            ->slug('-')
            ->upper()
            ->toString();

        return sprintf('lista-ferramentas-%s-%s.pdf', $toolCode, $issuedAt->format('Ymd-His'));
    }
}
