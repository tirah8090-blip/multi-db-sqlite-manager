<?php

namespace Tests\Feature\Api\V1;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProgramStudyTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_program_studies(): void
    {
        ProgramStudy::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/program-studies');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_program_study(): void
    {
        $data = [
            'code' => 'TI',
            'name' => 'Teknik Informatika',
        ];

        $response = $this->postJson('/api/v1/program-studies', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', 'TI');

        $this->assertDatabaseHas('program_studies', ['code' => 'TI']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/program-studies', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'name']);
    }

    public function test_can_show_program_study(): void
    {
        $programStudy = ProgramStudy::factory()->create();

        $response = $this->getJson("/api/v1/program-studies/{$programStudy->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $programStudy->id);
    }

    public function test_show_returns_404_for_invalid_program_study(): void
    {
        $response = $this->getJson('/api/v1/program-studies/99999');

        $response->assertNotFound();
    }

    public function test_can_update_program_study(): void
    {
        $programStudy = ProgramStudy::factory()->create();

        $response = $this->putJson("/api/v1/program-studies/{$programStudy->id}", [
            'name' => 'Updated Program',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'Updated Program');
    }

    public function test_can_delete_program_study(): void
    {
        $programStudy = ProgramStudy::factory()->create();

        $response = $this->deleteJson("/api/v1/program-studies/{$programStudy->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('program_studies', ['id' => $programStudy->id]);
    }
}
