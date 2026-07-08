@if ($companies->isEmpty())
    <p class="text-sm text-gray-600">{{ __('No clients found.') }}</p>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Client') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Admin Email') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Users') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Short URLs') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Created') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($companies as $company)
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $company->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $company->users->first()?->email ?? $company->email ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $company->users_count }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $company->short_urls_count }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $company->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $companies->links() }}
    </div>
@endif
