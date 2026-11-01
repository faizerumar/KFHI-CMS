<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_active_admin_who_can_log_in(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Name', 'System Administrator')
            ->expectsQuestion('Username', 'admin')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password', 'a-long-secure-password')
            ->expectsQuestion('Confirm password', 'a-long-secure-password')
            ->expectsOutput('Administrator account created. You can now sign in.')
            ->assertExitCode(0);

        $user = User::where('username', 'admin')->firstOrFail();

        $this->assertSame('admin', $user->role);
        $this->assertSame('active', $user->status);
        $this->assertTrue(Hash::check('a-long-secure-password', $user->password));

        $this->post(route('login.process'), [
            'username' => 'admin',
            'password' => 'a-long-secure-password',
        ])->assertRedirect('/admin/dashboard');
    }

    public function test_it_rejects_a_short_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Name', 'System Administrator')
            ->expectsQuestion('Username', 'admin')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password', 'short')
            ->expectsQuestion('Confirm password', 'short')
            ->expectsOutput('The password field must be at least 12 characters.')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }
}
