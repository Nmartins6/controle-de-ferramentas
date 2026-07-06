<?php

namespace App\Models;

use Database\Factories\EmployeeToolListItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeToolListItem extends Model
{
    /** @use HasFactory<EmployeeToolListItemFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_tool_list_id',
        'tool_type_id',
        'quantity',
        'condition',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<EmployeeToolList, EmployeeToolListItem>
     */
    public function employeeToolList(): BelongsTo
    {
        return $this->belongsTo(EmployeeToolList::class);
    }

    /**
     * @return BelongsTo<ToolType, EmployeeToolListItem>
     */
    public function toolType(): BelongsTo
    {
        return $this->belongsTo(ToolType::class);
    }

    /**
     * @return HasMany<ToolIncident>
     */
    public function toolIncidents(): HasMany
    {
        return $this->hasMany(ToolIncident::class);
    }
}
