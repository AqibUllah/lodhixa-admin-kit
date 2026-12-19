<x-filament-widgets::widget>
    <x-filament::section heading="System information" description="Runtime and environment details">
        <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
            @foreach ($items as $label => $value)
                <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-2 last:border-0 dark:border-white/5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ $label }}
                    </dt>
                    <dd class="text-sm font-medium text-gray-950 dark:text-white">
                        {{ $value }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </x-filament::section>
</x-filament-widgets::widget>
