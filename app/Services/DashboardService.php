<?php

namespace App\Services;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function dataFor(User $user): array
    {
        return [
            'companyCount' => $user->isSuperAdmin() ? Company::count() : null,
            'companies' => $user->isSuperAdmin() ? $this->companies() : null,
            'userCount' => $this->userCount($user),
            'shortUrlCount' => $this->shortUrlCount($user),
            'shortUrls' => $this->shortUrls($user),
            'teamMembers' => $user->isAdmin() ? $this->teamMembers($user) : null,
        ];
    }

    private function companies(): LengthAwarePaginator
    {
        return Company::query()
            ->withCount(['users', 'shortUrls'])
            ->with(['users' => fn ($query) => $query
                ->where('role', User::ROLE_ADMIN)
                ->oldest()])
            ->orderBy('name')
            ->paginate(10, ['*'], 'companies_page')
            ->withQueryString();
    }

    private function userCount(User $user): int
    {
        if ($user->isSuperAdmin()) {
            return User::count();
        }

        return User::where('company_id', $user->company_id)->count();
    }

    private function shortUrlCount(User $user): int
    {
        if ($user->isSuperAdmin()) {
            return ShortUrl::count();
        }

        if ($user->isAdmin()) {
            return ShortUrl::where('company_id', $user->company_id)->count();
        }

        return ShortUrl::where('user_id', $user->id)->count();
    }

    private function shortUrls(User $user): ?LengthAwarePaginator
    {
        if (! $user->isSuperAdmin() && ! $user->isAdmin() && ! $user->isMember()) {
            return null;
        }

        return ShortUrl::query()
            ->with(['company', 'user'])
            ->when($user->isAdmin(), fn ($query) => $query->where('company_id', $user->company_id))
            ->when($user->isMember(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->paginate(10, ['*'], 'short_urls_page')
            ->withQueryString();
    }

    private function teamMembers(User $user): LengthAwarePaginator
    {
        return User::query()
            ->with('company')
            ->where('company_id', $user->company_id)
            ->whereKeyNot($user->id)
            ->orderBy('name')
            ->paginate(10, ['*'], 'team_members_page')
            ->withQueryString();
    }
}
