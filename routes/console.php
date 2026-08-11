<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(static function (): void {
    Cache::put('scheduler:last-seen-at', now()->toIso8601String(), now()->addDay());
})
    ->name('scheduler-heartbeat')
    ->everyFiveMinutes()
    ->withoutOverlapping();
