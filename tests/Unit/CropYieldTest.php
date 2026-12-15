<?php

namespace Tests\Unit;

use App\Domain\Crops\FoodCrop;
use App\Domain\Crops\HorticultureCrop;
use PHPUnit\Framework\TestCase;

class CropYieldTest extends TestCase
{
    public function test_food_and_horticulture_crops_apply_their_own_yield_estimates(): void
    {
        $foodCrop = new FoodCrop('Padi', 6000);
        $horticultureCrop = new HorticultureCrop('Cabai', 9000);

        $this->assertSame('Pangan', $foodCrop->cropType());
        $this->assertSame(11040.0, $foodCrop->estimateYield(2));
        $this->assertSame('Hortikultura', $horticultureCrop->cropType());
        $this->assertSame(15300.0, $horticultureCrop->estimateYield(2));
    }
}
