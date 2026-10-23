<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\FollowUp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildOfficerFollowUpManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_child_officer_can_create_update_and_review_a_child_follow_up(): void
    {
        $officer = User::create([
            'name' => 'Follow-up Officer',
            'email' => 'follow-up-officer@example.test',
            'password' => 'password',
            'role' => 'child_officer',
            'status' => 'active',
        ]);
        $child = Child::create([
            'child_code' => 'CH-FOLLOW-UP',
            'first_name' => 'Follow-up',
            'last_name' => 'Child',
            'status' => 'active',
        ]);

        $this->actingAs($officer)
            ->get(route('child_officer.follow-ups.index'))
            ->assertOk()
            ->assertSee('Follow-up Management')
            ->assertSee('CH-FOLLOW-UP');

        $this->post(route('child_officer.follow-ups.store'), [
            'child_id' => $child->id,
            'category' => 'Welfare check',
            'description' => 'Check on school attendance.',
            'priority' => 'high',
            'next_follow_up_date' => today()->addDays(3)->toDateString(),
        ])->assertRedirect(route('child_officer.follow-ups.index'));

        $followUp = FollowUp::firstOrFail();
        $this->assertDatabaseHas('follow_ups', [
            'id' => $followUp->id,
            'child_id' => $child->id,
            'target_type' => Child::class,
            'assigned_to' => $officer->id,
            'priority' => 'high',
        ]);
        $this->assertDatabaseHas('follow_up_activities', [
            'follow_up_id' => $followUp->id,
            'user_id' => $officer->id,
            'activity' => 'Follow-up created.',
        ]);

        $this->patch(route('child_officer.follow-ups.update', $followUp), [
            'assigned_to' => $officer->id,
            'status' => 'in_progress',
            'next_follow_up_date' => today()->addDays(5)->toDateString(),
            'action_taken' => 'Spoke with the guardian and agreed on a school check-in.',
        ])->assertRedirect(route('child_officer.follow-ups.index'));

        $this->assertDatabaseHas('follow_ups', [
            'id' => $followUp->id,
            'status' => 'in_progress',
        ]);
        $this->assertDatabaseHas('follow_up_activities', [
            'follow_up_id' => $followUp->id,
            'user_id' => $officer->id,
        ]);

        $this->get(route('child_officer.follow-ups.index', ['status' => 'in_progress']))
            ->assertOk()
            ->assertSee('Spoke with the guardian and agreed on a school check-in.')
            ->assertSee('Follow-up Officer')
            ->assertSee('Update history');
    }
}
