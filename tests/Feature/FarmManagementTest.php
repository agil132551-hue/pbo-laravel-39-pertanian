<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\Land;
use App\Models\PlantingSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_login_and_registered_users_get_user_role(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $this->post('/register', [
            'name' => 'Petani Baru',
            'email' => 'baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'baru@example.test', 'role' => 'user']);
    }

    public function test_user_can_create_records_but_cannot_schedule_a_busy_land_twice(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $land = Land::create([
            'user_id' => $user->id,
            'name' => 'Lahan Uji',
            'location' => 'Bantul',
            'area_hectares' => 1.25,
            'soil_type' => 'Lempung',
            'status' => 'available',
        ]);
        $crop = Crop::create([
            'user_id' => $user->id,
            'name' => 'Jagung',
            'category' => 'Pangan',
            'planting_cycle_days' => 100,
            'target_yield_kg_per_hectare' => 5000,
        ]);

        $scheduleData = [
            'land_id' => $land->id,
            'crop_id' => $crop->id,
            'planted_at' => '2026-12-01',
            'expected_harvest_at' => '2027-03-11',
            'status' => 'growing',
            'fertilizer_plan' => 'Kompos',
        ];

        $this->post('/data/schedules', $scheduleData)->assertRedirect('/data/schedules');
        $this->assertDatabaseCount('planting_schedules', 1);
        $this->get('/dashboard')->assertOk()->assertSee('Jagung')->assertSee('ESTIMASI HASIL SIKLUS');
        $this->post('/data/schedules', $scheduleData)
            ->assertSessionHasErrors(['business' => 'Lahan ini masih memiliki jadwal tanam aktif.']);
        $this->assertDatabaseCount('planting_schedules', 1);
    }

    public function test_users_cannot_view_another_users_land_and_admin_can_view_user_directory(): void
    {
        $owner = User::factory()->create();
        $land = Land::create([
            'user_id' => $owner->id,
            'name' => 'Lahan Privat',
            'location' => 'Sleman',
            'area_hectares' => 1,
            'soil_type' => 'Andosol',
            'status' => 'available',
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/data/lands/'.$land->id.'/edit')
            ->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($owner->email);
    }

    public function test_user_registration_does_not_allow_promoting_self_to_admin(): void
    {
        $this->post('/register', [
            'name' => 'Calon Admin',
            'email' => 'calon-admin@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'calon-admin@example.test', 'role' => 'user']);
    }

    public function test_registered_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['email' => 'login@example.test', 'password' => bcrypt('password123')]);

        $this->post('/login', ['email' => '  LOGIN@EXAMPLE.TEST  ', 'password' => 'password123'])
            ->assertRedirect('/dashboard')
            ->assertSessionHas('_token');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_student_email_can_log_in(): void
    {
        $user = User::factory()->create([
            'name' => 'Agil Nopriatama',
            'email' => '2025606601048@student.umpi.ac.id',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => '2025606601048@STUDENT.UMPI.AC.ID',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_reports_unregistered_email_and_wrong_password_separately(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@example.test',
            'password' => bcrypt('password'),
        ]);

        $this->post('/login', [
            'email' => 'belumada@example.test',
            'password' => 'password',
        ])->assertSessionHasErrors([
            'email' => 'Email belum terdaftar. Gunakan email demo atau daftar akun baru.',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertSessionHasErrors([
            'email' => 'Password salah untuk email ini.',
        ]);
    }

    public function test_harvest_is_recorded_and_report_aggregates_production(): void
    {
        $user = User::factory()->create();
        $land = Land::create([
            'user_id' => $user->id,
            'name' => 'Petak Selatan',
            'location' => 'Bantul',
            'area_hectares' => 1,
            'soil_type' => 'Lempung',
            'status' => 'planted',
        ]);
        $crop = Crop::create([
            'user_id' => $user->id,
            'name' => 'Padi',
            'category' => 'Pangan',
            'planting_cycle_days' => 110,
            'target_yield_kg_per_hectare' => 6000,
        ]);
        $schedule = PlantingSchedule::create([
            'user_id' => $user->id,
            'land_id' => $land->id,
            'crop_id' => $crop->id,
            'planted_at' => '2026-08-01',
            'expected_harvest_at' => '2026-12-01',
            'status' => 'growing',
        ]);

        $this->actingAs($user)->post('/data/harvests', [
            'planting_schedule_id' => $schedule->id,
            'harvested_at' => '2026-12-01',
            'quantity_kg' => 4200,
            'quality' => 'Premium',
            'selling_price_per_kg' => 7000,
        ])->assertRedirect('/data/harvests');

        $this->assertDatabaseHas('planting_schedules', ['id' => $schedule->id, 'status' => 'harvested']);
        $this->get('/reports')->assertOk()->assertSee('4.200 kg')->assertSee('Rp 29.400.000');
    }
}
