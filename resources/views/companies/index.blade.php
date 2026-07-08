<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Companies') }}
            </h2>

            <a href="{{ route('companies.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                {{ __('Invite') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($companies->isEmpty())
                        <p>{{ __('No companies found.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Name') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Email') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Phone') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Users') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Short URLs') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($companies as $company)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $company->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $company->email ?: '-' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $company->phone ?: '-' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $company->users_count }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $company->short_urls_count }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6">
                            {{ $companies->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
