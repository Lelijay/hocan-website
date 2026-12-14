<?php

namespace App\Http\Controllers;

use App\Models\HealthReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Receives the uptime monitor's report.
 *
 * The monitor runs on a machine outside this host, so this endpoint is public
 * but authenticated with a shared secret in X-Health-Token, compared in
 * constant time. A wrong or missing token stores nothing.
 */
class HealthReportController extends Controller
{
    /** Rows kept; at one report per 15 minutes this is a bit over five days. */
    private const KEEP = 500;

    public function store(Request $request): JsonResponse
    {
        $expected = (string) config('services.health.token');

        if ($expected === '') {
            return response()->json(['status' => 'not configured'], 503);
        }

        $given = (string) $request->header('X-Health-Token', '');

        if ($given === '' || ! hash_equals($expected, $given)) {
            return response()->json(['status' => 'invalid token'], 401);
        }

        $validated = $request->validate([
            'checked_at' => ['required', 'date'],
            'healthy' => ['required', 'boolean'],
            'problems' => ['array'],
            'problems.*' => ['string', 'max:300'],
            'pages' => ['array'],
            'admin_login' => ['boolean'],
            'hsts' => ['boolean'],
            'certificate_days' => ['nullable', 'integer'],
        ]);

        $report = HealthReport::create([
            'checked_at' => Carbon::parse($validated['checked_at']),
            'healthy' => (bool) $validated['healthy'],
            'payload' => $validated,
        ]);

        HealthReport::query()
            ->where('id', '<=', $report->id - self::KEEP)
            ->delete();

        return response()->json(['status' => 'ok', 'id' => $report->id]);
    }
}
