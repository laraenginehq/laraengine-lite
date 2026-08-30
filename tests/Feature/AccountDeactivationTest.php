<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets a signed-in user deactivate their own account and signs them out', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('account.deactivate'), ['confirm' => '1']);

    $response->assertRedirect(route('landing'));
    $response->assertSessionHas('status');
    $this->assertGuest();

    $user->refresh();
    expect($user->is_active)->toBeFalse()
        ->and($user->deactivated_at)->not->toBeNull();
});

it('requires the confirmation checkbox', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('account.deactivate'), [])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('confirm');

    expect($user->fresh()->is_active)->toBeTrue();
});

it('locks the user out of login after self-deactivation', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('account.deactivate'), ['confirm' => '1']);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors();
    $this->assertGuest();
});

it('is not reachable by guests', function (): void {
    $this->post(route('account.deactivate'), ['confirm' => '1'])
        ->assertRedirect(route('login'));
});
