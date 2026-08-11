<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SignupIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_a_user_creates_an_active_account_and_sends_verification(): void
    {
        Notification::fake();

        $response = $this->post('/register?source=linkedin', [
            'name' => 'Taylor Developer',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'signup_source' => 'linkedin',
        ]);

        $response->assertRedirect('/home');

        $user = User::query()->where('email', 'taylor@example.com')->firstOrFail();

        $this->assertTrue($user->is_active);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_users_can_request_another_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)->post(route('verification.resend'));

        $response->assertRedirect();
        $response->assertSessionHas('resent', true);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_honeypot_blocks_spam_registration_attempts(): void
    {
        Queue::fake();

        $response = $this->from('/register')->post('/register', [
            'name' => 'FsbyjxSsnlFZDrJnT',
            'email' => 'eqo.jiw.uguv.a97.9@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'signup_source' => 'website',
            'company_website' => 'https://spam.example.com',
            'marketing_opt_in' => '1',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['company_website', 'marketing_opt_in']);
        $this->assertDatabaseMissing('users', ['email' => 'eqo.jiw.uguv.a97.9@gmail.com']);
        Queue::assertNothingPushed();
    }
}
