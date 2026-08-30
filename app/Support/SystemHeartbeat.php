<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * The read side of the heartbeat pattern.
 *
 * Two places in this kit write a "last seen" timestamp to the cache:
 *
 *  - App\Providers\AppServiceProvider hooks the queue events and refreshes
 *    `queue-worker:last-seen-at` every time the worker loops or touches a job.
 *  - routes/console.php schedules a `scheduler-heartbeat` command that refreshes
 *    `scheduler:last-seen-at` every five minutes.
 *
 * Writing those keys is only useful if something reads them, so this class is
 * the consumer: it reports whether each signal is fresh, stale, or has never
 * been seen. The dashboard renders it; a real deployment would also surface it
 * from a `/health` endpoint or a monitoring check.
 */
final readonly class SystemHeartbeat
{
    private function __construct(
        public string $label,
        public string $cacheKey,
        public ?CarbonImmutable $lastSeenAt,
        public int $staleAfterSeconds,
    ) {}

    public static function queueWorker(): self
    {
        return self::fromCacheKey('Queue worker', 'queue-worker:last-seen-at', staleAfterSeconds: 120);
    }

    public static function scheduler(): self
    {
        return self::fromCacheKey('Scheduler', 'scheduler:last-seen-at', staleAfterSeconds: 900);
    }

    private static function fromCacheKey(string $label, string $cacheKey, int $staleAfterSeconds): self
    {
        $raw = Cache::get($cacheKey);
        $lastSeenAt = null;

        if (is_string($raw) && $raw !== '') {
            try {
                $lastSeenAt = CarbonImmutable::parse($raw);
            } catch (Throwable) {
                $lastSeenAt = null;
            }
        }

        return new self($label, $cacheKey, $lastSeenAt, $staleAfterSeconds);
    }

    public function hasBeenSeen(): bool
    {
        return $this->lastSeenAt !== null;
    }

    public function secondsSinceLastSeen(): ?int
    {
        if ($this->lastSeenAt === null) {
            return null;
        }

        return (int) round($this->lastSeenAt->diffInSeconds(CarbonImmutable::now(), absolute: true));
    }

    public function isStale(): bool
    {
        $seconds = $this->secondsSinceLastSeen();

        return $seconds === null || $seconds > $this->staleAfterSeconds;
    }

    /**
     * @return 'unknown'|'stale'|'healthy'
     */
    public function status(): string
    {
        return match (true) {
            ! $this->hasBeenSeen() => 'unknown',
            $this->isStale() => 'stale',
            default => 'healthy',
        };
    }
}
