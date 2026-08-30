<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('falls back to the framework app name when no dedicated brand name is set', function (): void {
    if ((string) env('LARAENGINE_APP_NAME') !== '') {
        $this->markTestSkipped('LARAENGINE_APP_NAME is set in this environment.');
    }

    expect(config('laraengine.app_name'))
        ->toBeString()
        ->not->toBe('')
        ->toBe(config('app.name'));
});

it('renders the configured brand name in the page title and navigation', function (): void {
    config()->set('laraengine.app_name', 'Acme Prospecting Co');

    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('Acme Prospecting Co');
});

it('renders the configured public domain in the footer', function (): void {
    config()->set('laraengine.domain', 'acme.test');

    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('acme.test');
});
