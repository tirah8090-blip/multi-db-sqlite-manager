<?php

namespace Tests\Feature\Api\V1;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DomainTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_domains(): void
    {
        Domain::factory()->count(3)->create(['created_by' => $this->user->id]);

        $response = $this->getJson('/api/v1/admin/domains');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_domain(): void
    {
        $data = [
            'slug' => 'fakultas_teknik',
            'display_name' => 'Fakultas Teknik',
        ];

        $response = $this->postJson('/api/v1/admin/domains', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'fakultas_teknik');

        $this->assertDatabaseHas('domains', ['slug' => 'fakultas_teknik']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/admin/domains', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['slug', 'display_name']);
    }

    public function test_create_validates_slug_format(): void
    {
        $response = $this->postJson('/api/v1/admin/domains', [
            'slug' => '../etc/passwd',
            'display_name' => 'Test',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['slug']);
    }

    public function test_create_rejects_duplicate_slug(): void
    {
        Domain::create([
            'slug' => 'fakultas_teknik',
            'display_name' => 'Fakultas Teknik',
            'created_by' => $this->user->id,
        ]);

        $response = $this->postJson('/api/v1/admin/domains', [
            'slug' => 'fakultas_teknik',
            'display_name' => 'Duplicate',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['slug']);
    }

    public function test_can_show_domain(): void
    {
        $domain = Domain::create([
            'slug' => 'fakultas_teknik',
            'display_name' => 'Fakultas Teknik',
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson("/api/v1/admin/domains/{$domain->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.domain.slug', 'fakultas_teknik');
    }

    public function test_show_returns_404_for_invalid_domain(): void
    {
        $response = $this->getJson('/api/v1/admin/domains/99999');

        $response->assertNotFound();
    }

    public function test_can_update_domain(): void
    {
        $domain = Domain::create([
            'slug' => 'fakultas_teknik',
            'display_name' => 'Fakultas Teknik',
            'created_by' => $this->user->id,
        ]);

        $response = $this->putJson("/api/v1/admin/domains/{$domain->id}", [
            'display_name' => 'Updated Name',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.display_name', 'Updated Name');
    }

    public function test_can_delete_domain(): void
    {
        $domain = Domain::create([
            'slug' => 'fakultas_teknik',
            'display_name' => 'Fakultas Teknik',
            'created_by' => $this->user->id,
        ]);

        $response = $this->deleteJson("/api/v1/admin/domains/{$domain->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('domains', ['id' => $domain->id]);
    }

    public function test_unauthenticated_cannot_access_domains(): void
    {
        // Reset auth
        $this->app['auth']->forgetGuards();

        $response = $this->getJson('/api/v1/admin/domains');

        $response->assertUnauthorized();
    }
}
