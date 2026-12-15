<?php

namespace App\Domain\Harvest;

class HarvestReport
{
    use TracksHarvestStatistics;

    public function __construct(private float $quantityKg, private float $areaHectares) {}

    public static function formatKilograms(float $quantityKg): string
    {
        return number_format($quantityKg, 0, ',', '.').' kg';
    }

    public function summary(): array
    {
        return [
            'quantity_kg' => $this->quantityKg,
            'area_hectares' => $this->areaHectares,
            'yield_per_hectare' => $this->yieldPerHectare($this->quantityKg, $this->areaHectares),
        ];
    }
}
