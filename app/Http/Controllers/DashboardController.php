<?php

namespace App\Http\Controllers;

use App\Domain\Harvest\HarvestReport;
use App\Models\Crop;
use App\Models\Harvest;
use App\Models\Land;
use App\Models\PlantingSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $scope = fn (Builder $query) => $user->isAdmin() ? $query : $query->where('user_id', $user->id);

        $lands = Land::query()->tap($scope);
        $crops = Crop::query()->tap($scope);
        $schedules = PlantingSchedule::query()->tap($scope);
        $harvests = Harvest::query()->tap($scope);
        $harvestTotal = (float) (clone $harvests)->sum('quantity_kg');
        $landTotal = (float) (clone $lands)->sum('area_hectares');
        $report = (new HarvestReport($harvestTotal, $landTotal))->summary();

        $upcoming = (clone $schedules)
            ->with(['land', 'crop'])
            ->whereIn('status', ['planned', 'growing'])
            ->orderBy('expected_harvest_at')
            ->limit(5)
            ->get();

        $estimates = (clone $schedules)
            ->with(['land', 'crop'])
            ->whereIn('status', ['planned', 'growing'])
            ->get()
            ->map(fn (PlantingSchedule $schedule): array => [
                'crop' => $schedule->crop->name,
                'land' => $schedule->land->name,
                'date' => $schedule->expected_harvest_at,
                'quantity' => $schedule->crop->estimatedYield((float) $schedule->land->area_hectares),
            ]);

        return view('dashboard', [
            'stats' => [
                'land_count' => (clone $lands)->count(),
                'total_area' => $landTotal,
                'active_schedules' => (clone $schedules)->whereIn('status', ['planned', 'growing'])->count(),
                'harvest_total' => $harvestTotal,
            ],
            'report' => $report,
            'upcoming' => $upcoming,
            'estimates' => $estimates,
        ]);
    }

    public function reports(Request $request): View
    {
        $user = $request->user();
        $harvests = Harvest::query()
            ->with(['plantingSchedule.land', 'plantingSchedule.crop'])
            ->when(! $user->isAdmin(), fn (Builder $query) => $query->where('user_id', $user->id))
            ->orderByDesc('harvested_at')
            ->get();

        $months = $harvests
            ->groupBy(fn (Harvest $harvest): string => $harvest->harvested_at->format('Y-m'))
            ->take(6);

        return view('reports', [
            'harvests' => $harvests->take(50),
            'monthly' => $months,
            'totalKg' => (float) $harvests->sum('quantity_kg'),
            'totalValue' => (float) $harvests->sum(fn (Harvest $harvest): float => (float) $harvest->quantity_kg * (float) $harvest->selling_price_per_kg),
        ]);
    }
}
