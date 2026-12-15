<?php

namespace App\Domain\Crops;

abstract class CropPlant implements YieldEstimator
{
    protected string $name;

    public function __construct(string $name, private float $targetYieldPerHectare)
    {
        $this->setName($name);
    }

    public function __destruct()
    {
        $this->name = '';
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new \InvalidArgumentException('Nama tanaman tidak boleh kosong.');
        }

        $this->name = $name;
    }

    protected function targetYieldPerHectare(): float
    {
        return $this->targetYieldPerHectare;
    }

    abstract public function cropType(): string;
}
