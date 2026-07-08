<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserDirectoryService
{
    public function visibleFor(User $viewer): Collection
    {
        abort_unless($viewer->isSuperAdmin() || $viewer->isAdmin(), 403);

        return User::query()
            ->with('company')
            ->when($viewer->isAdmin(), fn ($query) => $query->where('company_id', $viewer->company_id))
            ->orderBy('name')
            ->get();
    }
}
