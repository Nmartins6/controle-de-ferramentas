<?php

namespace App\Application\ToolLists;

use App\Models\Position;
use App\Models\StandardToolKit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateStandardToolKitAction
{
    /**
     * @param  array{position_id: int, name: string, description?: string|null, is_primary?: bool}  $data
     */
    public function execute(array $data): StandardToolKit
    {
        $this->ensureActivePosition($data['position_id']);

        return DB::transaction(function () use ($data): StandardToolKit {
            $kit = StandardToolKit::query()->create([
                'position_id' => $data['position_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'active' => true,
                'is_primary' => $data['is_primary'] ?? false,
            ]);

            if ($kit->is_primary) {
                $this->unsetOtherPrimaryKits($kit);
            }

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

    private function unsetOtherPrimaryKits(StandardToolKit $kit): void
    {
        StandardToolKit::query()
            ->where('position_id', $kit->position_id)
            ->whereKeyNot($kit->id)
            ->update(['is_primary' => false]);
    }
}
