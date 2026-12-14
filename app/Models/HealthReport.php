<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A heartbeat from the uptime monitor (monitor.py) that runs outside the host.
 *
 * The monitor posts the result of each check; the admin panel reads the newest
 * row. The payload keeps the raw report so a new check can be added to the
 * monitor without a migration here.
 */
class HealthReport extends Model
{
    protected $fillable = ['checked_at', 'healthy', 'payload'];

    protected $casts = [
        'checked_at' => 'datetime',
        'healthy' => 'boolean',
        'payload' => 'array',
    ];

    public static function latestReport(): ?self
    {
        return static::query()->latest('checked_at')->latest('id')->first();
    }

    /**
     * The monitor runs every 15 minutes; two missed rounds and the data is old.
     */
    public function isStale(): bool
    {
        return $this->checked_at === null || $this->checked_at->lt(now()->subMinutes(45));
    }

    /**
     * @return array<string, array{status: int, seconds: float}>
     */
    public function pages(): array
    {
        return (array) data_get($this->payload, 'pages', []);
    }

    /**
     * @return array<int, string>
     */
    public function problems(): array
    {
        return array_values((array) data_get($this->payload, 'problems', []));
    }

    public function certificateDays(): ?int
    {
        $days = data_get($this->payload, 'certificate_days');

        return is_numeric($days) ? (int) $days : null;
    }
}
