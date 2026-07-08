<?php

namespace App\Services;

use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ShortUrlService
{
    public function visibleFor(User $user): Collection
    {
        return ShortUrl::query()
            ->with(['company', 'user'])
            ->when($user->isAdmin(), fn ($query) => $query->where('company_id', $user->company_id))
            ->when($user->isMember(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();
    }

    public function createFor(User $user, string $originalUrl): ShortUrl
    {
        if (! $user->canCreateShortUrls()) {
            abort(403);
        }

        if (! $user->company_id) {
            throw new InvalidArgumentException('Your account must belong to a company before creating short URLs.');
        }

        return ShortUrl::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'original_url' => $originalUrl,
            'short_code' => $this->generateUniqueCode(),
        ]);
    }

    public function findByCode(string $shortCode): ShortUrl
    {
        return ShortUrl::where('short_code', $shortCode)->firstOrFail();
    }

    private function generateUniqueCode(): string
    {
        do {
            $shortCode = Str::random(8);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        return $shortCode;
    }
}
