<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CompanyService
{
    public function allFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        abort_unless($user->isSuperAdmin(), 403);

        return Company::query()
            ->withCount(['users', 'shortUrls'])
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function createFor(User $user, array $data): Company
    {
        abort_unless($user->isSuperAdmin(), 403);

        return DB::transaction(function () use ($data): Company {
            $company = Company::create([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            User::create([
                'name' => $data['name'],
                'company_id' => $company->id,
                'email' => $data['email'],
                'email_verified_at' => now(),
                'role' => User::ROLE_ADMIN,
                'password' => '12345678',
            ]);

            return $company;
        });
    }
}
