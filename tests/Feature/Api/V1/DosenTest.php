<?php

namespace Tests\Feature\Api\V1;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DosenTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_dosens(): void
    {
        Dosen::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/dosens');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_dosen(): void
    {
        $data = [
            'dosen_id' => 'DSN001',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@example.com',
            'nidn' => '1234567890',
        ];

        $response = $this->postJson('/api/v1/dosens', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.dosen_id', 'DSN001');

        $this->assertDatabaseHas('dosens', ['dosen_id' => 'DSN001']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/dosens', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'dosen_id',
                'first_name',
                'last_name',
                'email',
                'nidn',
            ]);
    }

    public function test_can_show_dosen(): void
    {
        $dosen = Dosen::factory()->create();

        $response = $this->getJson("/api/v1/dosens/{$dosen->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $dosen->id);
    }

    public function test_show_returns_404_for_invalid_dosen(): void
    {
        $response = $this->getJson('/api/v1/dosens/99999');

        $response->assertNotFound();
    }

    public function test_can_update_dosen(): void
    {
        $dosen = Dosen::factory()->create();

        $response = $this->putJson("/api/v1/dosens/{$dosen->id}", [
            'first_name' => 'Updated',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.first_name', 'Updated');
    }

    public function test_can_delete_dosen(): void
    {
        $dosen = Dosen::factory()->create();

        $response = $this->deleteJson("/api/v1/dosens/{$dosen->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('dosens', ['id' => $dosen->id]);
    }
}
