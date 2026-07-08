<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use InvalidArgumentException;

class UserInvitationService
{
    /**
     * @return array<int, string>
     */
    public function availableRolesFor(User $inviter): array
    {
        if ($inviter->isSuperAdmin()) {
            return [User::ROLE_ADMIN];
        }

        if ($inviter->isAdmin()) {
            return [User::ROLE_ADMIN, User::ROLE_MEMBER];
        }

        return [];
    }

    public function invite(User $inviter, array $data): User
    {
        $role = $data['role'];

        if (! in_array($role, $this->availableRolesFor($inviter), true)) {
            abort(403);
        }

        $company = $this->companyForInvitation($inviter, $data);

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => '12345678',
            'role' => $role,
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);
    }

    private function companyForInvitation(User $inviter, array $data): Company
    {
        if ($inviter->isSuperAdmin()) {
            return Company::findOrFail($data['company_id']);
        }

        if ($inviter->isAdmin() && $inviter->company) {
            return $inviter->company;
        }

        throw new InvalidArgumentException('Your account must belong to a company before inviting users.');
    }
}
