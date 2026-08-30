<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

it('shows the "forgot password" request form', function (): void {
    $this->get(route('password.request'))->assertOk();
});

it('emails a reset link for a known address', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);
});

it('resets the password with a valid token, signs the user in, and burns the token', function (): void {
    $user = User::factory()->create(['password' => Hash::make('old-password')]);
    $token = Password::broker()->createToken($user);

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'brand-new-password',
        'password_confirmation' => 'brand-new-password',
    ]);

    $response->assertRedirect('/home')->assertSessionHasNoErrors();
    expect(Hash::check('brand-new-password', $user->fresh()->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);

    // The same token cannot be replayed.
    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'another-password',
        'password_confirmation' => 'another-password',
    ])->assertSessionHasErrors('email');
});

it('refuses to reset with a bogus token', function (): void {
    $user = User::factory()->create(['password' => Hash::make('old-password')]);

    $this->from(route('password.reset', 'wrong-token'))->post(route('password.update'), [
        'token' => 'wrong-token',
        'email' => $user->email,
        'password' => 'brand-new-password',
        'password_confirmation' => 'brand-new-password',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});
