@php
    $showClient = $showClient ?? false;
    $showCreatedBy = $showCreatedBy ?? false;
@endphp

@if ($shortUrls->isEmpty())
    <p class="text-sm text-gray-600">{{ __('No short URLs found.') }}</p>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Short URL') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Original URL') }}</th>
                    @if ($showCreatedBy)
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Created By') }}</th>
                    @endif
                    @if ($showClient)
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Client') }}</th>
                    @endif
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Created') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($shortUrls as $shortUrl)
                    <tr>
                        <td class="px-4 py-2 text-sm">
                            <a class="text-indigo-600 hover:text-indigo-900" href="{{ route('short-urls.redirect', $shortUrl->short_code) }}" target="_blank">
                                {{ route('short-urls.redirect', $shortUrl->short_code) }}
                            </a>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-700 break-all">{{ $shortUrl->original_url }}</td>
                        @if ($showCreatedBy)
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $shortUrl->user->name }}</td>
                        @endif
                        @if ($showClient)
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $shortUrl->company->name }}</td>
                        @endif
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $shortUrl->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $shortUrls->links() }}
    </div>
@endif
