<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Short URLs') }}
            </h2>

            @if (auth()->user()->canCreateShortUrls())
                <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Create') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($shortUrls->isEmpty())
                        <p>{{ __('No short URLs found.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Short URL') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Original URL') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Created By') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Company') }}</th>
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
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $shortUrl->user->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $shortUrl->company->name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
