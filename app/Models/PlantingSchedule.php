<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantingSchedule extends Model
{
    protected $fillable = [
        'user_id', 'land_id', 'crop_id', 'planted_at', 'expected_harvest_at',
        'fertilizer_plan', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return ['planted_at' => 'date', 'expected_harvest_at' => 'date'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }
}
