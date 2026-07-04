<?php

namespace App\Application\Positions;

use App\Models\Position;

final class DeactivatePositionAction
{
    public function execute(Position $position): Position
    {
        $position->update(['active' => false]);

        return $position;
    }
}
