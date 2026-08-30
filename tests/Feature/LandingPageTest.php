<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the marketing landing page', function (): void {
    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('Laravel 13', false);
});

it('marks the landing page as indexable and app pages as noindex', function (): void {
    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('name="robots" content="index, follow"', false);

    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('name="robots" content="noindex, nofollow"', false);
});

it('emits SoftwareApplication structured data on the landing page', function (): void {
    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('"@type": "SoftwareApplication"', false)
        ->assertSee('application/ld+json', false);
});
