<x-filament-widgets::widget>
    <x-filament::section heading="Quick actions" description="Common administrative tasks">
        @if ($actions === [])
            <p class="text-sm text-gray-500 dark:text-gray-400">
                No quick actions are available for your account.
            </p>
        @else
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($actions as $action)
                    <a
                        href="{{ $action['url'] }}"
                        class="group flex items-start gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-primary-400 hover:bg-gray-50 dark:border-white/10 dark:hover:border-primary-500 dark:hover:bg-white/5"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                            <x-filament::icon :icon="$action['icon']" class="h-5 w-5" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-gray-950 group-hover:text-primary-600 dark:text-white dark:group-hover:text-primary-400">
                                {{ $action['label'] }}
                            </span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400">
                                {{ $action['description'] }}
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
