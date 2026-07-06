<?php

namespace App\Application\ToolLists;

use App\Models\Position;
use App\Models\StandardToolKit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class UpdateStandardToolKitAction
{
    /**
     * @param  array{
     *     position_id: int,
     *     name: string,
     *     description?: string|null,
     *     active?: bool,
     *     is_primary?: bool
     * }  $data
     */
    public function execute(StandardToolKit $kit, array $data): StandardToolKit
    {
        $this->ensureActivePosition($data['position_id']);

        return DB::transaction(function () use ($kit, $data): StandardToolKit {
            $active = $data['active'] ?? $kit->active;
            $isPrimary = $active ? ($data['is_primary'] ?? $kit->is_primary) : false;

            if ($isPrimary) {
                $this->unsetOtherPrimaryKits($kit, $data['position_id']);
            }

            $kit->update([
                'position_id' => $data['position_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'active' => $active,
                'is_primary' => $isPrimary,
            ]);

            return $kit;
        });
    }

    private function ensureActivePosition(int $positionId): void
    {
        $positionIsActive = Position::query()
            ->active()
            ->whereKey($positionId)
            ->exists();

        if ($positionIsActive) {
            return;
        }

        throw ValidationException::withMessages([
            'position_id' => 'O cargo vinculado deve estar ativo.',
        ]);
    }

    private function unsetOtherPrimaryKits(StandardToolKit $kit, int $positionId): void
    {
        StandardToolKit::query()
            ->where('position_id', $positionId)
            ->whereKeyNot($kit->id)
            ->update(['is_primary' => false]);
    }
}
