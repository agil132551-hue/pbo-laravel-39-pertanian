<?php

namespace App\Models;

use App\Domain\Crops\FoodCrop;
use App\Domain\Crops\HorticultureCrop;
use App\Domain\Crops\YieldEstimator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    protected $fillable = [
        'user_id', 'name', 'category', 'variety', 'planting_cycle_days', 'target_yield_kg_per_hectare',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function plantingSchedules(): HasMany
    {
        return $this->hasMany(PlantingSchedule::class);
    }

    public function yieldEstimator(): YieldEstimator
    {
        $type = $this->category === 'Hortikultura' ? HorticultureCrop::class : FoodCrop::class;

        return new $type($this->name, (float) $this->target_yield_kg_per_hectare);
    }

    public function estimatedYield(float $areaHectares): float
    {
        return $this->yieldEstimator()->estimateYield($areaHectares);
    }
}
