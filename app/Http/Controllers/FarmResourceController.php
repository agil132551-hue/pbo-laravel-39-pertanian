<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidPlantingException;
use App\Models\Crop;
use App\Models\Harvest;
use App\Models\Land;
use App\Models\PlantingSchedule;
use App\Services\PlantingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FarmResourceController extends Controller
{
    public function __construct(private PlantingService $plantingService) {}

    public function index(Request $request, string $resource): View
    {
        $this->ensureResource($resource);
        $user = $request->user();
        $query = $this->queryFor($resource, $user->id, $user->isAdmin());

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->trim().'%';
            $columns = match ($resource) {
                'lands' => ['name', 'location', 'soil_type'],
                'crops' => ['name', 'category', 'variety'],
                'schedules' => ['fertilizer_plan', 'status'],
                'harvests' => ['quality', 'notes'],
            };

            $query->where(function (Builder $builder) use ($columns, $search, $resource): void {
                foreach ($columns as $column) {
                    $builder->orWhere($column, 'like', $search);
                }

                if ($resource === 'schedules') {
                    $builder->orWhereHas('crop', fn (Builder $crop) => $crop->where('name', 'like', $search))
                        ->orWhereHas('land', fn (Builder $land) => $land->where('name', 'like', $search));
                } elseif ($resource === 'harvests') {
                    $builder->orWhereHas('plantingSchedule.crop', fn (Builder $crop) => $crop->where('name', 'like', $search))
                        ->orWhereHas('plantingSchedule.land', fn (Builder $land) => $land->where('name', 'like', $search));
                }
            });
        }

        if ($request->filled('status') && in_array($resource, ['lands', 'schedules'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('quality') && $resource === 'harvests') {
            $query->where('quality', $request->string('quality')->toString());
        }

        $rows = $query->latest()->paginate(10)->withQueryString();

        return view('farm.index', [
            'resource' => $resource,
            'title' => $this->title($resource),
            'rows' => $rows,
            'cells' => $rows->getCollection()->map(fn ($row): array => $this->cells($resource, $row)),
        ]);
    }

    public function create(Request $request, string $resource): View
    {
        $this->ensureResource($resource);

        return view('farm.form', $this->formData($resource, null, $request->user()));
    }

    public function edit(Request $request, string $resource, int $id): View
    {
        $this->ensureResource($resource);
        $item = $this->queryFor($resource, $request->user()->id, $request->user()->isAdmin())
            ->findOrFail($id);

        return view('farm.form', $this->formData($resource, $item, $request->user()));
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $this->ensureResource($resource);
        $data = $this->validatedData($request, $resource);
        $userId = (int) $request->user()->id;

        try {
            if ($resource === 'schedules') {
                $this->plantingService->create($data, $userId);
            } elseif ($resource === 'harvests') {
                DB::transaction(function () use ($data, $userId): void {
                    $schedule = PlantingSchedule::query()->findOrFail($data['planting_schedule_id']);

                    if ($schedule->harvests()->exists()) {
                        throw new InvalidPlantingException('Jadwal ini sudah memiliki catatan panen.');
                    }

                    Harvest::create([...$data, 'user_id' => $userId]);
                    $schedule->update(['status' => 'harvested']);
                    $schedule->land->update(['status' => 'available']);
                });
            } else {
                $this->modelFor($resource)::create([...$data, 'user_id' => $userId]);
            }
        } catch (InvalidPlantingException $exception) {
            return back()->withInput()->withErrors(['business' => $exception->getMessage()]);
        }

        return redirect()->route('farm.index', $resource)->with('success', $this->title($resource).' berhasil ditambahkan.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $this->ensureResource($resource);
        $user = $request->user();
        $item = $this->queryFor($resource, $user->id, $user->isAdmin())->findOrFail($id);
        $data = $this->validatedData($request, $resource, $item->id);

        try {
            if ($resource === 'schedules') {
                $this->plantingService->update($item, $data);
            } elseif ($resource === 'harvests') {
                $item->update($data);
            } else {
                $item->update($data);
            }
        } catch (InvalidPlantingException $exception) {
            return back()->withInput()->withErrors(['business' => $exception->getMessage()]);
        }

        return redirect()->route('farm.index', $resource)->with('success', $this->title($resource).' berhasil diperbarui.');
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $this->ensureResource($resource);
        $item = $this->queryFor($resource, $request->user()->id, $request->user()->isAdmin())->findOrFail($id);
        $land = $resource === 'schedules' ? $item->land : null;
        $item->delete();

        if ($land !== null) {
            $land->update(['status' => 'available']);
        }

        return redirect()->route('farm.index', $resource)->with('success', $this->title($resource).' berhasil dihapus.');
    }

    private function queryFor(string $resource, int $userId, bool $isAdmin): Builder
    {
        $model = $this->modelFor($resource);
        $query = $model::query();

        if (! $isAdmin) {
            $query->where('user_id', $userId);
        }

        return match ($resource) {
            'schedules' => $query->with(['land', 'crop', 'owner']),
            'harvests' => $query->with(['plantingSchedule.land', 'plantingSchedule.crop', 'owner']),
            default => $query,
        };
    }

    private function modelFor(string $resource): string
    {
        return match ($resource) {
            'lands' => Land::class,
            'crops' => Crop::class,
            'schedules' => PlantingSchedule::class,
            'harvests' => Harvest::class,
            default => abort(404),
        };
    }

    private function ensureResource(string $resource): void
    {
        abort_unless(in_array($resource, ['lands', 'crops', 'schedules', 'harvests'], true), 404);
    }

    private function title(string $resource): string
    {
        return match ($resource) {
            'lands' => 'Lahan',
            'crops' => 'Tanaman',
            'schedules' => 'Jadwal tanam',
            'harvests' => 'Hasil panen',
        };
    }

    private function cells(string $resource, Land|Crop|PlantingSchedule|Harvest $row): array
    {
        return match ($resource) {
            'lands' => [$row->name, $row->location, number_format((float) $row->area_hectares, 2, ',', '.').' ha', $row->soil_type, $row->status],
            'crops' => [$row->name, $row->category, $row->variety ?: '—', $row->planting_cycle_days.' hari', number_format((float) $row->target_yield_kg_per_hectare, 0, ',', '.').' kg/ha'],
            'schedules' => [$row->crop->name, $row->land->name, $row->planted_at->format('d M Y'), $row->expected_harvest_at->format('d M Y'), $row->status],
            'harvests' => [$row->plantingSchedule->crop->name, $row->plantingSchedule->land->name, $row->harvested_at->format('d M Y'), number_format((float) $row->quantity_kg, 0, ',', '.').' kg', $row->quality],
        };
    }

    private function formData(string $resource, Land|Crop|PlantingSchedule|Harvest|null $item, object $user): array
    {
        $ownerQuery = fn (Builder $query) => $user->isAdmin() ? $query : $query->where('user_id', $user->id);
        $options = match ($resource) {
            'schedules' => [
                'lands' => Land::query()->tap($ownerQuery)->orderBy('name')->get(),
                'crops' => Crop::query()->tap($ownerQuery)->orderBy('name')->get(),
            ],
            'harvests' => [
                'schedules' => PlantingSchedule::query()->tap($ownerQuery)->with(['land', 'crop'])
                    ->where(function (Builder $query) use ($item): void {
                        $query->whereIn('status', ['planned', 'growing']);
                        if ($item !== null) {
                            $query->orWhereKey($item->planting_schedule_id);
                        }
                    })
                    ->orderBy('expected_harvest_at')->get(),
            ],
            default => [],
        };

        return [
            'resource' => $resource,
            'title' => $this->title($resource),
            'item' => $item,
            'options' => $options,
        ];
    }

    private function validatedData(Request $request, string $resource, ?int $ignoreId = null): array
    {
        $userId = (int) $request->user()->id;
        $isAdmin = $request->user()->isAdmin();
        $owned = fn (string $table) => Rule::exists($table, 'id')->where(
            fn ($query) => $isAdmin ? $query : $query->where('user_id', $userId)
        );

        return match ($resource) {
            'lands' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'location' => ['required', 'string', 'max:180'],
                'area_hectares' => ['required', 'numeric', 'gt:0', 'max:100000'],
                'soil_type' => ['required', 'string', 'max:80'],
                'status' => ['required', Rule::in(['available', 'planted', 'resting'])],
            ]),
            'crops' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'category' => ['required', Rule::in(['Pangan', 'Hortikultura'])],
                'variety' => ['nullable', 'string', 'max:120'],
                'planting_cycle_days' => ['required', 'integer', 'between:1,1000'],
                'target_yield_kg_per_hectare' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            ]),
            'schedules' => $request->validate([
                'land_id' => ['required', 'integer', $owned('lands')],
                'crop_id' => ['required', 'integer', $owned('crops')],
                'planted_at' => ['required', 'date'],
                'expected_harvest_at' => ['required', 'date', 'after_or_equal:planted_at'],
                'fertilizer_plan' => ['nullable', 'string', 'max:180'],
                'status' => ['required', Rule::in(['planned', 'growing', 'harvested', 'cancelled'])],
                'notes' => ['nullable', 'string', 'max:2000'],
            ]),
            'harvests' => $request->validate([
                'planting_schedule_id' => [
                    'required',
                    'integer',
                    $owned('planting_schedules'),
                    Rule::unique('harvests', 'planting_schedule_id')->ignore($ignoreId),
                ],
                'harvested_at' => ['required', 'date'],
                'quantity_kg' => ['required', 'numeric', 'gt:0', 'max:100000000'],
                'quality' => ['required', Rule::in(['Premium', 'Baik', 'Perlu sortir'])],
                'selling_price_per_kg' => ['nullable', 'numeric', 'gte:0', 'max:100000000'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ]),
        };
    }
}
