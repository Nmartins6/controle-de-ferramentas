<?php

namespace App\Models;

use Database\Factories\ToolDeliveryItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolDeliveryItem extends Model
{
    /** @use HasFactory<ToolDeliveryItemFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tool_delivery_id',
        'tool_type_id',
        'quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<ToolDelivery, ToolDeliveryItem>
     */
    public function toolDelivery(): BelongsTo
    {
        return $this->belongsTo(ToolDelivery::class);
    }

    /**
     * @return BelongsTo<ToolType, ToolDeliveryItem>
     */
    public function toolType(): BelongsTo
    {
        return $this->belongsTo(ToolType::class);
    }
}
