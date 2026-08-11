<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $heartbeat = static function (): void {
            Cache::put('queue-worker:last-seen-at', now()->toIso8601String(), now()->addHour());
        };

        // Keep heartbeat fresh even when the worker is idle and no jobs are being processed.
        Queue::looping(static function () use ($heartbeat): void {
            $heartbeat();
        });

        Queue::before(static function (JobProcessing $event) use ($heartbeat): void {
            $heartbeat();
        });

        Queue::after(static function (JobProcessed $event) use ($heartbeat): void {
            $heartbeat();
        });

        Queue::failing(static function (JobFailed $event) use ($heartbeat): void {
            $heartbeat();
        });
    }
}
