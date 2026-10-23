<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\Event;
use App\Models\QRCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnumeratorAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_enumerator_can_record_attendance_from_a_full_child_qr_url(): void
    {
        $enumerator = User::create([
            'name' => 'Enumerator',
            'email' => 'scanner@example.test',
            'password' => 'password',
            'role' => 'enumerator',
            'status' => 'active',
        ]);
        $event = Event::create([
            'event_code' => 'EV-SCAN',
            'title' => 'Attendance test',
            'event_date' => today(),
            'enable_attendance' => true,
        ]);
        $event->enumerators()->attach($enumerator->id);

        $child = Child::create([
            'child_code' => 'CH-SCAN',
            'first_name' => 'Test',
            'last_name' => 'Child',
            'status' => 'active',
        ]);
        $token = str_repeat('a', 64);
        QRCode::create([
            'child_id' => $child->id,
            'token_hash' => hash('sha256', $token),
            'status' => 'active',
        ]);

        $response = $this->actingAs($enumerator)
            ->postJson(route('enumerator.events.attendance.scan', $event), [
                'token' => url('/qr/scan/'.$token),
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('child.code', 'CH-SCAN');
        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'child_id' => $child->id,
            'method' => 'qr',
            'status' => 'present',
        ]);

        $this->get(route('enumerator.events.attendance', $event))
            ->assertOk()
            ->assertSee('Scan child QR code')
            ->assertSee('camera-placeholder')
            ->assertSee('Stop camera');
    }
}
