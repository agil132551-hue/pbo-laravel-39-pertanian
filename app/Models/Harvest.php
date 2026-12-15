<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    protected $fillable = [
        'user_id', 'planting_schedule_id', 'harvested_at', 'quantity_kg',
        'quality', 'selling_price_per_kg', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'harvested_at' => 'date',
            'quantity_kg' => 'decimal:2',
            'selling_price_per_kg' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function plantingSchedule(): BelongsTo
    {
        return $this->belongsTo(PlantingSchedule::class);
    }
}
