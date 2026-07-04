<?php

namespace Tests\Feature\Api\V1;

use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AcademicYearTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_academic_years(): void
    {
        AcademicYear::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/academic-years');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_academic_year(): void
    {
        $data = [
            'year' => '2024/2025',
            'semester' => 'Ganjil',
        ];

        $response = $this->postJson('/api/v1/academic-years', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.year', '2024/2025');

        $this->assertDatabaseHas('academic_years', ['year' => '2024/2025']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/academic-years', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['year', 'semester']);
    }

    public function test_can_show_academic_year(): void
    {
        $academicYear = AcademicYear::factory()->create();

        $response = $this->getJson("/api/v1/academic-years/{$academicYear->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $academicYear->id);
    }

    public function test_show_returns_404_for_invalid_academic_year(): void
    {
        $response = $this->getJson('/api/v1/academic-years/99999');

        $response->assertNotFound();
    }

    public function test_can_update_academic_year(): void
    {
        $academicYear = AcademicYear::factory()->create();

        $response = $this->putJson("/api/v1/academic-years/{$academicYear->id}", [
            'semester' => 'Genap',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.semester', 'Genap');
    }

    public function test_can_delete_academic_year(): void
    {
        $academicYear = AcademicYear::factory()->create();

        $response = $this->deleteJson("/api/v1/academic-years/{$academicYear->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('academic_years', ['id' => $academicYear->id]);
    }
}
