<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_lists_company_short_urls_with_actions(): void
    {
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $otherCompany = Company::create([
            'name' => 'Other Ltd',
            'email' => 'admin@other.test',
        ]);
        $admin = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_ADMIN,
        ]);
        $otherAdmin = User::factory()->create([
            'company_id' => $otherCompany->id,
            'role' => User::ROLE_ADMIN,
        ]);
        User::factory()->create([
            'name' => 'Visible Member',
            'email' => 'visible-member@acme.test',
            'company_id' => $company->id,
            'role' => User::ROLE_MEMBER,
        ]);
        User::factory()->create([
            'name' => 'Hidden Member',
            'email' => 'hidden-member@other.test',
            'company_id' => $otherCompany->id,
            'role' => User::ROLE_MEMBER,
        ]);

        ShortUrl::create([
            'company_id' => $company->id,
            'user_id' => $admin->id,
            'original_url' => 'https://example.com/visible',
            'short_code' => 'visible1',
        ]);
        ShortUrl::create([
            'company_id' => $otherCompany->id,
            'user_id' => $otherAdmin->id,
            'original_url' => 'https://example.com/hidden',
            'short_code' => 'hidden1',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('URL Shorteners')
            ->assertSee('Team Members')
            ->assertSee('Generate')
            ->assertSee('Invite Team Member')
            ->assertSee('https://example.com/visible')
            ->assertDontSee('https://example.com/hidden')
            ->assertSee('Visible Member')
            ->assertDontSee('Hidden Member');
    }

    public function test_generated_short_url_redirects_admin_to_dashboard(): void
    {
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $admin = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this
            ->actingAs($admin)
            ->post(route('short-urls.store'), [
                'original_url' => 'https://example.com/new',
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('short_urls', [
            'company_id' => $company->id,
            'user_id' => $admin->id,
            'original_url' => 'https://example.com/new',
        ]);
    }

    public function test_original_url_must_be_unique(): void
    {
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $admin = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_ADMIN,
        ]);

        ShortUrl::create([
            'company_id' => $company->id,
            'user_id' => $admin->id,
            'original_url' => 'https://example.com/existing',
            'short_code' => 'exists01',
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(route('short-urls.create'))
            ->post(route('short-urls.store'), [
                'original_url' => 'https://example.com/existing',
            ]);

        $response
            ->assertRedirect(route('short-urls.create'))
            ->assertSessionHasErrors('original_url');
    }

    public function test_admin_invites_team_member_with_static_password(): void
    {
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $admin = User::factory()->create([
            'company_id' => $company->id,
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this
            ->actingAs($admin)
            ->followingRedirects()
            ->post(route('users.invite.store'), [
                'name' => 'Team Member',
                'email' => 'member@acme.test',
                'role' => User::ROLE_MEMBER,
            ]);

        $response
            ->assertOk()
            ->assertSee('User is created.')
            ->assertDontSee('12345678');

        $member = User::where('email', 'member@acme.test')->first();

        $this->assertNotNull($member);
        $this->assertSame('Team Member', $member->name);
        $this->assertSame(User::ROLE_MEMBER, $member->role);
        $this->assertSame($company->id, $member->company_id);
        $this->assertTrue(Hash::check('12345678', $member->password));
    }
}
