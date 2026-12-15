<?php

namespace Database\Seeders;

use App\Models\Crop;
use App\Models\Harvest;
use App\Models\Land;
use App\Models\PlantingSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::updateOrCreate(
            ['email' => '2025606601048@student.umpi.ac.id'],
            [
                'name' => 'Agil Nopriatama',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
        );

        $admin = User::firstOrCreate(['email' => 'admin@taniruang.test'], [
            'name' => 'Agil Nopriatama',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $farmer = User::firstOrCreate(['email' => 'petani@taniruang.test'], [
            'name' => 'Petani Demo',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $riceField = Land::firstOrCreate(
            ['user_id' => $farmer->id, 'name' => 'Sawah Timur'],
            ['location' => 'Sleman, Yogyakarta', 'area_hectares' => 1.50, 'soil_type' => 'Lempung', 'status' => 'planted'],
        );
        $garden = Land::firstOrCreate(
            ['user_id' => $farmer->id, 'name' => 'Kebun Sido Makmur'],
            ['location' => 'Bantul, Yogyakarta', 'area_hectares' => 0.75, 'soil_type' => 'Andosol', 'status' => 'available'],
        );
        $rice = Crop::firstOrCreate(
            ['user_id' => $farmer->id, 'name' => 'Padi'],
            ['category' => 'Pangan', 'variety' => 'Inpari 32', 'planting_cycle_days' => 110, 'target_yield_kg_per_hectare' => 6000],
        );
        $chili = Crop::firstOrCreate(
            ['user_id' => $farmer->id, 'name' => 'Cabai Merah'],
            ['category' => 'Hortikultura', 'variety' => 'Lado F1', 'planting_cycle_days' => 90, 'target_yield_kg_per_hectare' => 9000],
        );

        PlantingSchedule::firstOrCreate(
            ['user_id' => $farmer->id, 'land_id' => $riceField->id, 'crop_id' => $rice->id],
            [
                'planted_at' => now()->subDays(30)->toDateString(),
                'expected_harvest_at' => now()->addDays(80)->toDateString(),
                'fertilizer_plan' => 'Kompos awal, NPK saat vegetatif',
                'status' => 'growing',
                'notes' => 'Jaga jadwal irigasi dan pantau hama.',
            ],
        );

        $harvestSchedule = PlantingSchedule::firstOrCreate(
            ['user_id' => $farmer->id, 'land_id' => $garden->id, 'crop_id' => $chili->id],
            [
                'planted_at' => now()->subDays(130)->toDateString(),
                'expected_harvest_at' => now()->subDays(15)->toDateString(),
                'fertilizer_plan' => 'Pupuk kandang sebelum tanam',
                'status' => 'harvested',
            ],
        );

        Harvest::firstOrCreate(
            ['user_id' => $farmer->id, 'planting_schedule_id' => $harvestSchedule->id],
            [
                'harvested_at' => now()->subDays(15)->toDateString(),
                'quantity_kg' => 2800,
                'quality' => 'Baik',
                'selling_price_per_kg' => 18000,
                'notes' => 'Panen bertahap, kondisi buah baik.',
            ],
        );
    }
}
