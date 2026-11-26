<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => 'unknown@test.local',
                'password' => 'incorrect-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'unknown@test.local',
            'password' => 'incorrect-password',
        ])
            ->assertStatus(429);
    }

    public function test_registration_ignores_is_admin_mass_assignment(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'user@test.local',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'is_admin' => true,
        ]);

        $this->assertFalse(
            User::where('email', 'user@test.local')->firstOrFail()->is_admin
        );
    }
}
