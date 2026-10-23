<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\QRCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildOfficerQrScanningTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_scan_a_generated_qr_url_and_load_child_data(): void
    {
        $officer = User::create([
            'name' => 'QR Officer',
            'email' => 'qr-officer@example.test',
            'password' => 'password',
            'role' => 'child_officer',
            'status' => 'active',
        ]);
        $child = Child::create([
            'child_code' => 'CH-QR-100',
            'first_name' => 'QR',
            'last_name' => 'Child',
            'status' => 'active',
            'district' => 'Colombo',
        ]);
        $token = str_repeat('a', 64);
        $qrCode = QRCode::create([
            'child_id' => $child->id,
            'token_hash' => hash('sha256', $token),
            'status' => 'active',
        ]);

        $this->actingAs($officer)
            ->get(route('child_officer.qr.scan'))
            ->assertOk()
            ->assertSee(route('child_officer.qr.lookup'), false)
            ->assertSee('Enter a QR URL or token');

        $this->postJson(route('child_officer.qr.lookup'), [
            'token' => url('/qr/scan/' . $token),
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('child.child_code', 'CH-QR-100')
            ->assertJsonPath('child.full_name', 'QR Child')
            ->assertJsonPath('child.district', 'Colombo');

        $this->assertNotNull($qrCode->fresh()->last_scanned_at);
    }

    public function test_officer_cannot_scan_inactive_or_unknown_qr_codes(): void
    {
        $officer = User::create([
            'name' => 'QR Officer',
            'email' => 'qr-officer-inactive@example.test',
            'password' => 'password',
            'role' => 'child_officer',
            'status' => 'active',
        ]);
        $child = Child::create([
            'child_code' => 'CH-QR-INACTIVE',
            'first_name' => 'Inactive',
            'last_name' => 'Child',
            'status' => 'inactive',
        ]);
        $token = str_repeat('b', 64);
        QRCode::create([
            'child_id' => $child->id,
            'token_hash' => hash('sha256', $token),
            'status' => 'active',
        ]);

        $this->actingAs($officer)
            ->postJson(route('child_officer.qr.lookup'), ['token' => $token])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'This child record is inactive.');

        $this->postJson(route('child_officer.qr.lookup'), ['token' => str_repeat('c', 64)])
            ->assertNotFound()
            ->assertJsonPath('message', 'Invalid or inactive QR code.');
    }
}
