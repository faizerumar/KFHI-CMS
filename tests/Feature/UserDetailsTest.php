<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_a_user_record_from_user_management(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
        ]);
        $member = User::create([
            'name' => 'Field Member',
            'username' => 'field-member',
            'email' => 'member@example.test',
            'password' => 'password',
            'role' => 'field_officer',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('users.show', $member))
            ->assertOk()
            ->assertSee('Field Member')
            ->assertSee('field-member')
            ->assertSee('member@example.test')
            ->assertSee(route('users.edit', $member), false);
    }
}
