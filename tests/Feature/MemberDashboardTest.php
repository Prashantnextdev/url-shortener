<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_dashboard_lists_own_short_urls_with_generate_button(): void
    {
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $member = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_MEMBER,
        ]);
        $otherMember = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_MEMBER,
        ]);

        ShortUrl::create([
            'company_id' => $company->id,
            'user_id' => $member->id,
            'original_url' => 'https://example.com/visible',
            'short_code' => 'visible1',
        ]);
        ShortUrl::create([
            'company_id' => $company->id,
            'user_id' => $otherMember->id,
            'original_url' => 'https://example.com/hidden',
            'short_code' => 'hidden1',
        ]);

        $response = $this
            ->actingAs($member)
            ->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('URL Shorteners')
            ->assertSee('Generate')
            ->assertSee('https://example.com/visible')
            ->assertDontSee('https://example.com/hidden')
            ->assertDontSee('Team Members')
            ->assertDontSee('Invite Team Member');
    }
}
