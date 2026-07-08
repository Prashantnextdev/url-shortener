@props(['message' => null])

@if ($message)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3500)"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed right-10 top-10 z-50 max-w-sm rounded-md bg-green-600 px-4 py-3 text-sm font-medium text-green shadow-lg sm:right-6 sm:top-6"
        role="status"
    >
        {{ $message }}
    </div>
@endif
