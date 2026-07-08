<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanyInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_invite_client_with_admin_user(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $response = $this
            ->actingAs($superAdmin)
            ->followingRedirects()
            ->post(route('companies.store'), [
                'name' => 'Acme Ltd',
                'email' => 'admin@acme.test',
            ]);

        $response
            ->assertOk()
            ->assertSee('Client is created.')
            ->assertDontSee('12345678');

        $company = Company::where('name', 'Acme Ltd')->first();

        $this->assertNotNull($company);
        $this->assertSame('admin@acme.test', $company->email);

        $admin = User::where('email', 'admin@acme.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame($company->id, $admin->company_id);
        $this->assertTrue(Hash::check('12345678', $admin->password));
    }

    public function test_super_admin_dashboard_lists_clients_with_pagination(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        Company::query()->insert(
            collect(range(1, 12))
                ->map(fn (int $index): array => [
                    'name' => sprintf('Client %02d', $index),
                    'email' => sprintf('client%02d@example.test', $index),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
                ->all()
        );

        $response = $this
            ->actingAs($superAdmin)
            ->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Invite Client')
            ->assertSee('Client 01')
            ->assertSee('Client 10')
            ->assertDontSee('Client 11');
    }

    public function test_super_admin_dashboard_lists_short_urls_without_generate_button(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
        $company = Company::create([
            'name' => 'Acme Ltd',
            'email' => 'admin@acme.test',
        ]);
        $admin = User::factory()->create([
            'name' => 'Acme Admin',
            'company_id' => $company->id,
            'role' => User::ROLE_ADMIN,
        ]);

        ShortUrl::create([
            'company_id' => $company->id,
            'user_id' => $admin->id,
            'original_url' => 'https://example.com/acme',
            'short_code' => 'acme1234',
        ]);

        $response = $this
            ->actingAs($superAdmin)
            ->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Clients')
            ->assertSee('Invite')
            ->assertSee('URL Shorteners')
            ->assertSee('https://example.com/acme')
            ->assertSee('Acme Ltd')
            ->assertDontSee('Generate');
    }
}
