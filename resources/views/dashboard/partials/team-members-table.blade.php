@if ($teamMembers->isEmpty())
    <p class="text-sm text-gray-600">{{ __('No team members found.') }}</p>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Name') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Email') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Role') }}</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Created') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($teamMembers as $teamMember)
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $teamMember->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $teamMember->email }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $teamMember->role }}</td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $teamMember->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $teamMembers->links() }}
    </div>
@endif
