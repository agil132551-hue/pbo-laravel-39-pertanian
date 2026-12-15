<?php

namespace App\Services;

use App\Exceptions\InvalidPlantingException;
use App\Models\Land;
use App\Models\PlantingSchedule;
use Illuminate\Support\Facades\DB;

class PlantingService
{
    public function create(array $data, int $userId): PlantingSchedule
    {
        try {
            return DB::transaction(function () use ($data, $userId): PlantingSchedule {
                $this->ensureLandIsAvailable((int) $data['land_id']);

                $schedule = PlantingSchedule::create([...$data, 'user_id' => $userId]);
                $schedule->land->update(['status' => 'planted']);

                return $schedule;
            });
        } catch (InvalidPlantingException $exception) {
            throw $exception;
        }
    }

    public function update(PlantingSchedule $schedule, array $data): PlantingSchedule
    {
        return DB::transaction(function () use ($schedule, $data): PlantingSchedule {
            $previousLandId = (int) $schedule->land_id;
            $landId = (int) ($data['land_id'] ?? $previousLandId);
            $status = $data['status'] ?? $schedule->status;

            if (in_array($status, ['planned', 'growing'], true)) {
                $this->ensureLandIsAvailable($landId, $schedule->id);
            }

            $schedule->update($data);
            Land::query()->findOrFail($landId)->update([
                'status' => in_array($schedule->status, ['planned', 'growing'], true) ? 'planted' : 'available',
            ]);

            if ($previousLandId !== $landId) {
                $stillActive = PlantingSchedule::query()
                    ->where('land_id', $previousLandId)
                    ->whereIn('status', ['planned', 'growing'])
                    ->exists();
                if (! $stillActive) {
                    Land::query()->whereKey($previousLandId)->update(['status' => 'available']);
                }
            }

            return $schedule->refresh();
        });
    }

    private function ensureLandIsAvailable(int $landId, ?int $ignoreScheduleId = null): void
    {
        $query = PlantingSchedule::query()
            ->where('land_id', $landId)
            ->whereIn('status', ['planned', 'growing']);

        if ($ignoreScheduleId !== null) {
            $query->whereKeyNot($ignoreScheduleId);
        }

        if ($query->exists()) {
            throw new InvalidPlantingException('Lahan ini masih memiliki jadwal tanam aktif.');
        }
    }
}
