<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            @if (auth()->user()->isSuperAdmin())
                <a href="{{ route('companies.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Invite Client') }}
                </a>
            @elseif (auth()->user()->isAdmin())
                <div class="flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('Generate') }}
                    </a>
                    <a href="{{ route('users.invite.create') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                        {{ __('Invite Team Member') }}
                    </a>
                </div>
            @elseif (auth()->user()->isMember())
                <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Generate') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (auth()->user()->isSuperAdmin())
                <x-dashboard-card
                    :title="__('Clients')"
                    :description="__('Manage client companies and their admin accounts.')"
                    :action-url="route('companies.create')"
                    :action-label="__('Invite')"
                >
                    @include('dashboard.partials.clients-table', ['companies' => $companies])
                </x-dashboard-card>

                <x-dashboard-card
                    :title="__('URL Shorteners')"
                    :description="__('View generated links across all clients.')"
                >
                    @include('dashboard.partials.short-urls-table', [
                        'shortUrls' => $shortUrls,
                        'showClient' => true,
                    ])
                </x-dashboard-card>
            @elseif (auth()->user()->isAdmin())
                <x-dashboard-card
                    :title="__('URL Shorteners')"
                    :description="__('Review links created by your team.')"
                    :action-url="route('short-urls.create')"
                    :action-label="__('Generate')"
                >
                    @include('dashboard.partials.short-urls-table', [
                        'shortUrls' => $shortUrls,
                        'showCreatedBy' => true,
                    ])
                </x-dashboard-card>

                <x-dashboard-card
                    :title="__('Team Members')"
                    :description="__('Review users assigned to your client account.')"
                    :action-url="route('users.invite.create')"
                    :action-label="__('Invite')"
                >
                    @include('dashboard.partials.team-members-table', ['teamMembers' => $teamMembers])
                </x-dashboard-card>
            @elseif (auth()->user()->isMember())
                <x-dashboard-card
                    :title="__('URL Shorteners')"
                    :description="__('Manage the short links you generated.')"
                    :action-url="route('short-urls.create')"
                    :action-label="__('Generate')"
                >
                    @include('dashboard.partials.short-urls-table', ['shortUrls' => $shortUrls])
                </x-dashboard-card>
            @else
                <div class="grid gap-4 md:grid-cols-3">
                    @if (! is_null($companyCount))
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="text-sm font-medium text-gray-500">{{ __('Clients') }}</div>
                                <div class="mt-2 text-3xl font-semibold text-gray-900">{{ $companyCount }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-sm font-medium text-gray-500">{{ __('Users') }}</div>
                            <div class="mt-2 text-3xl font-semibold text-gray-900">{{ $userCount }}</div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-sm font-medium text-gray-500">{{ __('Short URLs') }}</div>
                            <div class="mt-2 text-3xl font-semibold text-gray-900">{{ $shortUrlCount }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
