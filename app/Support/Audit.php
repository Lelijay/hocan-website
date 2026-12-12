<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Append-only record of security-relevant events. Every write is best effort:
 * an audit failure must never break the action being audited.
 */
class Audit
{
    public static function record(string $event, ?Model $subject = null, array $meta = [], ?int $userId = null, string $description = ''): void
    {
        try {
            AuditLog::create([
                'user_id' => $userId ?? Auth::id(),
                'event' => $event,
                'subject_type' => $subject ? $subject::class : null,
                'subject_id' => $subject?->getKey(),
                'description' => $description !== '' ? $description : $event,
                'meta' => $meta ?: null,
                'ip_address' => Request::ip(),
                'user_agent' => substr((string) Request::userAgent(), 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
