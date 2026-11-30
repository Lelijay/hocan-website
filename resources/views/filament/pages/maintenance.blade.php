{{-- Maintenance screen: cache controls for a host without Terminal. --}}
<x-filament-panels::page>
    <div class="grid gap-6 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Rebuild caches</x-slot>
            <x-slot name="description">
                Run this after an update or after changing .env. It rebuilds the config, route and view caches so the site
                picks up the new files.
            </x-slot>

            <x-filament::button wire:click="rebuildCaches" wire:loading.attr="disabled">
                Rebuild caches
            </x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Clear caches</x-slot>
            <x-slot name="description">
                Use this if the site shows an old page, a missing menu entry, or an error straight after a change.
            </x-slot>

            <x-filament::button color="gray" wire:click="clearCaches" wire:loading.attr="disabled">
                Clear caches
            </x-filament::button>
        </x-filament::section>
    </div>

    @if ($output !== '')
        <x-filament::section>
            <x-slot name="heading">Last result</x-slot>
            <pre class="overflow-x-auto whitespace-pre-wrap text-sm">{{ $output }}</pre>
        </x-filament::section>
    @endif

    <x-filament::section>
        <x-slot name="heading">Server</x-slot>

        <dl class="grid gap-2 text-sm sm:grid-cols-2">
            @foreach ($this->facts() as $label => $value)
                <div class="flex gap-2">
                    <dt class="font-medium">{{ $label }}:</dt>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </x-filament::section>
</x-filament-panels::page>
