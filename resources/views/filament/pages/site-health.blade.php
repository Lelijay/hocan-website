<x-filament-panels::page>
    @php
        $report = $this->getReport();
        $recent = $this->getRecentReports();
    @endphp

    @if (! $report)
        <x-filament::section>
            <div class="flex items-start gap-3">
                <x-filament::badge color="warning">Waiting</x-filament::badge>
                <div class="text-sm text-gray-600 dark:text-gray-300">
                    <p>No health report has arrived yet.</p>
                    <p class="mt-1">
                        The monitor on the office PC posts one every 15 minutes. It must hold the
                        site's <code>HEALTH_TOKEN</code> before the first report is accepted.
                    </p>
                </div>
            </div>
        </x-filament::section>
    @else
        @php
            $problems = $report->problems();
            $stale = $report->isStale();
            $healthy = $report->healthy && ! $stale;
        @endphp

        <x-filament::section>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Last check</p>
                    <p class="text-lg font-semibold text-gray-950 dark:text-white">
                        {{ $report->checked_at?->format('d M Y H:i') }}
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            ({{ $report->checked_at?->diffForHumans() }})
                        </span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($stale)
                        <x-filament::badge color="warning">Monitor silent</x-filament::badge>
                    @elseif ($report->healthy)
                        <x-filament::badge color="success">All checks passing</x-filament::badge>
                    @else
                        <x-filament::badge color="danger">Problems found</x-filament::badge>
                    @endif
                </div>
            </div>

            @if ($stale)
                <p class="mt-3 text-sm text-amber-700 dark:text-amber-400">
                    The last report is older than 45 minutes. The monitor runs every 15 minutes, so the
                    PC that runs it may be off or offline.
                </p>
            @endif

            @if ($problems !== [])
                <ul class="mt-4 list-disc space-y-1 pl-5 text-sm text-red-700 dark:text-red-400">
                    @foreach ($problems as $problem)
                        <li>{{ $problem }}</li>
                    @endforeach
                </ul>
            @endif
        </x-filament::section>

        <div class="grid gap-4 md:grid-cols-3">
            <x-filament::section>
                <p class="text-sm text-gray-500 dark:text-gray-400">Admin login</p>
                <p class="mt-1 text-lg font-semibold {{ data_get($report->payload, 'admin_login') ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400' }}">
                    {{ data_get($report->payload, 'admin_login') ? 'Reachable' : 'Not reachable' }}
                </p>
            </x-filament::section>

            <x-filament::section>
                <p class="text-sm text-gray-500 dark:text-gray-400">HTTPS enforcement (HSTS)</p>
                <p class="mt-1 text-lg font-semibold {{ data_get($report->payload, 'hsts') ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400' }}">
                    {{ data_get($report->payload, 'hsts') ? 'Active' : 'Missing' }}
                </p>
            </x-filament::section>

            <x-filament::section>
                <p class="text-sm text-gray-500 dark:text-gray-400">TLS certificate</p>
                @php $days = $report->certificateDays(); @endphp
                <p class="mt-1 text-lg font-semibold {{ $days !== null && $days < 14 ? 'text-red-700 dark:text-red-400' : 'text-gray-950 dark:text-white' }}">
                    {{ $days !== null ? $days . ' days left' : 'Unknown' }}
                </p>
            </x-filament::section>
        </div>

        <x-filament::section>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">Page response times</p>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-2 pr-4">Page</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Response</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @foreach ($report->pages() as $path => $page)
                            @php $status = (int) data_get($page, 'status', 0); @endphp
                            <tr>
                                <td class="py-2 pr-4 font-mono text-gray-700 dark:text-gray-300">{{ $path }}</td>
                                <td class="py-2 pr-4">
                                    <span class="{{ $status === 200 ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400' }}">
                                        {{ $status === 0 ? 'no response' : $status }}
                                    </span>
                                </td>
                                <td class="py-2 text-gray-700 dark:text-gray-300">
                                    {{ data_get($page, 'seconds', '0') }} s
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">Recent checks</p>
            <div class="mt-3 space-y-1 text-sm">
                @foreach ($recent as $entry)
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-gray-500 dark:text-gray-400">{{ $entry->checked_at?->format('d M H:i') }}</span>
                        @if ($entry->healthy)
                            <span class="text-green-700 dark:text-green-400">OK</span>
                        @else
                            <span class="text-red-700 dark:text-red-400">{{ implode('; ', $entry->problems()) ?: 'Problem' }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
