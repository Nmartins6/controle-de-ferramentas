<?php

namespace App\Models;

use Database\Factories\StandardToolKitItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StandardToolKitItem extends Model
{
    /** @use HasFactory<StandardToolKitItemFactory> */
    use HasFactory;

    protected $fillable = [
        'standard_tool_kit_id',
        'tool_type_id',
        'quantity',
        'required',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'required' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<StandardToolKit, StandardToolKitItem>
     */
    public function standardToolKit(): BelongsTo
    {
        return $this->belongsTo(StandardToolKit::class);
    }

    /**
     * @return BelongsTo<ToolType, StandardToolKitItem>
     */
    public function toolType(): BelongsTo
    {
        return $this->belongsTo(ToolType::class);
    }
}
