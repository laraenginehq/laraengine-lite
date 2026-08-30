<?php

declare(strict_types=1);

use App\Support\SystemHeartbeat;
use Illuminate\Support\Facades\Cache;

it('reports "unknown" when the cache key has never been written', function (): void {
    Cache::forget('queue-worker:last-seen-at');

    $heartbeat = SystemHeartbeat::queueWorker();

    expect($heartbeat->hasBeenSeen())->toBeFalse()
        ->and($heartbeat->secondsSinceLastSeen())->toBeNull()
        ->and($heartbeat->isStale())->toBeTrue()
        ->and($heartbeat->status())->toBe('unknown');
});

it('reports "healthy" for a fresh timestamp', function (): void {
    Cache::put('queue-worker:last-seen-at', now()->toIso8601String());

    $heartbeat = SystemHeartbeat::queueWorker();

    expect($heartbeat->hasBeenSeen())->toBeTrue()
        ->and($heartbeat->secondsSinceLastSeen())->toBeLessThan(5)
        ->and($heartbeat->isStale())->toBeFalse()
        ->and($heartbeat->status())->toBe('healthy');
});

it('reports "stale" once the timestamp is older than the threshold', function (): void {
    Cache::put('scheduler:last-seen-at', now()->subMinutes(30)->toIso8601String());

    $heartbeat = SystemHeartbeat::scheduler();

    expect($heartbeat->hasBeenSeen())->toBeTrue()
        ->and($heartbeat->isStale())->toBeTrue()
        ->and($heartbeat->status())->toBe('stale');
});

it('does not blow up on a garbage cache value', function (): void {
    Cache::put('queue-worker:last-seen-at', 'not-a-date');

    $heartbeat = SystemHeartbeat::queueWorker();

    expect($heartbeat->hasBeenSeen())->toBeFalse()
        ->and($heartbeat->status())->toBe('unknown');
});
