<?php

namespace App\Domain\Crops;

class HorticultureCrop extends CropPlant
{
    public function cropType(): string
    {
        return 'Hortikultura';
    }

    public function estimateYield(float $areaHectares): float
    {
        return round($areaHectares * $this->targetYieldPerHectare() * 0.85, 2);
    }
}
