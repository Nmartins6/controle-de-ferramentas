<?php

namespace App\Application\ToolLists;

use App\Models\StandardToolKit;

final class DeactivateStandardToolKitAction
{
    public function execute(StandardToolKit $kit): StandardToolKit
    {
        $kit->update([
            'active' => false,
            'is_primary' => false,
        ]);

        return $kit;
    }
}
