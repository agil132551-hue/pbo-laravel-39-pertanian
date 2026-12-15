<?php

namespace App\Domain\Harvest;

trait TracksHarvestStatistics
{
    public function yieldPerHectare(float $quantityKg, float $areaHectares): float
    {
        return $areaHectares > 0 ? round($quantityKg / $areaHectares, 2) : 0.0;
    }
}
