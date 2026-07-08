@props([
    'title',
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>

                @if ($description)
                    <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
                @endif
            </div>

            @if ($actionUrl && $actionLabel)
                <div class="shrink-0">
                    <a href="{{ $actionUrl }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                        {{ $actionLabel }}
                    </a>
                </div>
            @endif
        </div>

        {{ $slot }}
    </div>
</div>
