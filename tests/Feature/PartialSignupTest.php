<?php

declare(strict_types=1);

use App\Models\PartialSignup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('records a partial signup when the visitor has typed a name and a valid email', function (): void {
    $response = $this->postJson(route('partial-signups.store'), [
        'name' => 'Jamie Prospect',
        'email' => 'jamie@example.com',
        'signup_source' => 'launch-post',
        'company_website' => '',
    ]);

    $response->assertOk()->assertJson(['status' => 'ok']);

    $this->assertDatabaseHas('partial_signups', [
        'email' => 'jamie@example.com',
        'name' => 'Jamie Prospect',
        'signup_source' => 'launch-post',
        'converted_at' => null,
    ]);
});

it('updates the existing row instead of duplicating when the same email comes back', function (): void {
    PartialSignup::factory()->create(['email' => 'again@example.com', 'name' => 'Old Name']);

    $this->postJson(route('partial-signups.store'), [
        'name' => 'New Name',
        'email' => 'again@example.com',
    ])->assertOk();

    expect(PartialSignup::query()->where('email', 'again@example.com')->count())->toBe(1);
    $this->assertDatabaseHas('partial_signups', ['email' => 'again@example.com', 'name' => 'New Name']);
});

it('rejects a submission where the honeypot field is filled', function (): void {
    $response = $this->postJson(route('partial-signups.store'), [
        'name' => 'Spam Bot',
        'email' => 'bot@example.com',
        'company_website' => 'http://spam.example',
    ]);

    $response->assertStatus(422)->assertJson(['status' => 'invalid']);
    $this->assertDatabaseMissing('partial_signups', ['email' => 'bot@example.com']);
});

it('rejects a malformed email without creating a row', function (): void {
    $this->postJson(route('partial-signups.store'), [
        'name' => 'Fat Finger',
        'email' => 'not-an-email',
    ])->assertStatus(422);

    $this->assertDatabaseCount('partial_signups', 0);
});

it('marks a captured partial signup as converted once the person finishes registering', function (): void {
    Notification::fake();

    PartialSignup::factory()->create(['email' => 'converts@example.com']);

    $this->post('/register', [
        'name' => 'Converts Later',
        'email' => 'converts@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/home');

    $this->assertDatabaseHas('users', ['email' => 'converts@example.com']);

    $row = PartialSignup::query()->where('email', 'converts@example.com')->firstOrFail();
    expect($row->converted_at)->not->toBeNull();
});
