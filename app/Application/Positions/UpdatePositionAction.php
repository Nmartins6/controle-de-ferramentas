<?php

namespace App\Application\Positions;

use App\Models\Position;

final class UpdatePositionAction
{
    /**
     * @param  array{name: string, description?: string|null, active?: bool}  $data
     */
    public function execute(Position $position, array $data): Position
    {
        $position->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'active' => $data['active'] ?? $position->active,
        ]);

        return $position;
    }
}
