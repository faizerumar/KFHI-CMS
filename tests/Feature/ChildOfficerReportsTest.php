<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\FollowUp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildOfficerReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_child_officer_report_route_shows_database_children_and_applies_filters(): void
    {
        $officer = $this->makeOfficer();
        $matchingChild = Child::create([
            'child_code' => 'CH-REPORT-1',
            'first_name' => 'Report',
            'last_name' => 'Match',
            'date_of_birth' => today()->subYears(10)->toDateString(),
            'gender' => 'female',
            'school_name' => 'Central School',
            'grade' => '5',
            'district' => 'Colombo',
            'gn_division' => 'North',
            'status' => 'active',
        ]);
        Child::create([
            'child_code' => 'CH-REPORT-2',
            'first_name' => 'Other',
            'last_name' => 'Child',
            'school_name' => 'Other School',
            'district' => 'Kandy',
            'status' => 'inactive',
        ]);
        $followUp = new FollowUp([
            'description' => 'Past due support check',
            'status' => 'pending',
            'priority' => 'high',
            'next_follow_up_date' => today()->subDay(),
        ]);
        $followUp->target()->associate($matchingChild);
        $followUp->save();

        $this->actingAs($officer)
            ->get(route('child_officer.reports.index'))
            ->assertOk()
            ->assertSee('Child Reports')
            ->assertSee('CH-REPORT-1')
            ->assertSee('Central School')
            ->assertSee('With overdue follow-ups')
            ->assertSee(route('child_officer.reports.export'), false);

        $this->get(route('child_officer.reports.index', [
            'district' => 'Colombo',
            'school' => 'Central School',
            'follow_up' => 'overdue',
        ]))
            ->assertOk()
            ->assertSee('CH-REPORT-1')
            ->assertDontSee('CH-REPORT-2');
    }

    public function test_child_officer_can_export_filtered_report_as_csv(): void
    {
        $this->actingAs($this->makeOfficer());
        Child::create([
            'child_code' => 'CH-CSV-1',
            'first_name' => 'CSV',
            'last_name' => 'Child',
            'gender' => 'other',
            'status' => 'active',
        ]);

        $response = $this->get(route('child_officer.reports.export', ['status' => 'active']));

        $response->assertOk();
        $this->assertStringContainsString('CH-CSV-1', $response->streamedContent());
        $this->assertStringContainsString('Overdue Follow-ups', $response->streamedContent());
    }

    private function makeOfficer(): User
    {
        return User::create([
            'name' => 'Report Officer',
            'email' => 'report-officer-' . uniqid() . '@example.test',
            'password' => 'password',
            'role' => 'child_officer',
            'status' => 'active',
        ]);
    }
}
