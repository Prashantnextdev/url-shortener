<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users') }}
            </h2>

            <a href="{{ route('users.invite.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                {{ __('Create') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($users->isEmpty())
                        <p>{{ __('No users found.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Name') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Email') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Role') }}</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('Company') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($users as $user)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $user->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $user->email }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $user->role }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $user->company?->name ?: '-' }}</td>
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
