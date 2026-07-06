<?php

namespace App\Models;

use Database\Factories\ToolRequestItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolRequestItem extends Model
{
    /** @use HasFactory<ToolRequestItemFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tool_request_id',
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
     * @return BelongsTo<ToolRequest, ToolRequestItem>
     */
    public function toolRequest(): BelongsTo
    {
        return $this->belongsTo(ToolRequest::class);
    }

    /**
     * @return BelongsTo<ToolType, ToolRequestItem>
     */
    public function toolType(): BelongsTo
    {
        return $this->belongsTo(ToolType::class);
    }
}
