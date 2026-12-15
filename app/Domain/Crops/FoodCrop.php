<?php

namespace App\Domain\Crops;

class FoodCrop extends CropPlant
{
    public function cropType(): string
    {
        return 'Pangan';
    }

    public function estimateYield(float $areaHectares): float
    {
        return round($areaHectares * $this->targetYieldPerHectare() * 0.92, 2);
    }
}
