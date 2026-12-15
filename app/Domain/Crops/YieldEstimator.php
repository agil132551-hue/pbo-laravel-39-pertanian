<?php

namespace App\Domain\Crops;

interface YieldEstimator
{
    public function estimateYield(float $areaHectares): float;
}
