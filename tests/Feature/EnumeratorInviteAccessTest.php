<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnumeratorInviteAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_enumerator_links_page(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'invite-admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.enumerator-invites.index'))
            ->assertOk()
            ->assertSee('Create an enumerator link')
            ->assertSee('Enumerator Links');
    }

    public function test_non_admin_cannot_open_enumerator_links_page(): void
    {
        $enumerator = User::create([
            'name' => 'Enumerator',
            'email' => 'invite-enumerator@example.test',
            'password' => 'password',
            'role' => 'enumerator',
            'status' => 'active',
        ]);

        $this->actingAs($enumerator)
            ->get(route('admin.enumerator-invites.index'))
            ->assertForbidden();
    }
}
