<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildOfficerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_current_counts_and_links_to_working_features(): void
    {
        $officer = User::create([
            'name' => 'Dashboard Officer',
            'email' => 'dashboard-officer@example.test',
            'password' => 'password',
            'role' => 'child_officer',
            'status' => 'active',
        ]);

        Child::create([
            'child_code' => 'CH-ACTIVE',
            'first_name' => 'Active',
            'last_name' => 'Child',
            'status' => 'active',
        ]);
        Child::create([
            'child_code' => 'CH-INACTIVE',
            'first_name' => 'Inactive',
            'last_name' => 'Child',
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($officer)
            ->get(route('child_officer.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Officer')
            ->assertSee('Total Children')
            ->assertSee('Active Children')
            ->assertSee('Inactive Children')
            ->assertSee('CH-ACTIVE')
            ->assertSee('CH-INACTIVE')
            ->assertSee(route('child_officer.children.index'), false)
            ->assertSee(route('child_officer.children.index', ['status' => 'active']), false)
            ->assertSee(route('child_officer.children.index', ['status' => 'inactive']), false)
            ->assertSee(route('child_officer.follow-ups.index'), false)
            ->assertSee(route('child_officer.reports.index'), false);

        $response->assertSee('2')
            ->assertSee('1')
            ->assertSee('0');

        $this->get(route('child_officer.children.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('CH-ACTIVE')
            ->assertDontSee('CH-INACTIVE');

        foreach ([
            'child_officer.children.create',
            'child_officer.guardians.create',
            'child_officer.qr.scan',
            'child_officer.follow-ups.index',
            'child_officer.reports.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }
}
