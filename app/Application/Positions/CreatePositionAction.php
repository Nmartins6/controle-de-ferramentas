<?php

namespace App\Application\Positions;

use App\Models\Position;

final class CreatePositionAction
{
    /**
     * @param  array{name: string, description?: string|null}  $data
     */
    public function execute(array $data): Position
    {
        return Position::query()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'active' => true,
        ]);
    }
}
