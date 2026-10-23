<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_without_data(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_field_officer_dashboard_renders_without_assigned_follow_ups(): void
    {
        $officer = User::create([
            'name' => 'Field Officer',
            'email' => 'field-officer@example.test',
            'password' => 'password',
            'role' => 'field_officer',
            'status' => 'active',
        ]);

        $this->actingAs($officer)
            ->get(route('field_officer.dashboard'))
            ->assertOk();
    }

    public function test_enumerator_dashboard_and_submissions_render_without_assignments(): void
    {
        $enumerator = User::create([
            'name' => 'Enumerator',
            'email' => 'enumerator@example.test',
            'password' => 'password',
            'role' => 'enumerator',
            'status' => 'active',
        ]);

        $this->actingAs($enumerator)
            ->get(route('enumerator.dashboard'))
            ->assertOk();

        $this->get(route('enumerator.submissions'))
            ->assertOk()
            ->assertSee('officer-sidebar')
            ->assertSee('officer-nav-link');

        $this->get(route('child_officer.qr.scan'))
            ->assertOk()
            ->assertSee('officer-sidebar')
            ->assertSee('officer-nav-link')
            ->assertSee('Scan Child QR');
    }
}
