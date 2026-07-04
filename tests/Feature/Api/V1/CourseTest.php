<?php

namespace Tests\Feature\Api\V1;

use App\Models\Course;
use App\Models\Dosen;
use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected ProgramStudy $programStudy;
    protected Dosen $dosen;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
        $this->programStudy = ProgramStudy::factory()->create();
        $this->dosen = Dosen::factory()->create();
    }

    public function test_can_list_courses(): void
    {
        Course::factory()->count(3)->create([
            'program_study_id' => $this->programStudy->id,
            'dosen_id' => $this->dosen->id,
        ]);

        $response = $this->getJson('/api/v1/courses');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_course(): void
    {
        $data = [
            'course_id' => 'CRS001',
            'name' => 'Algebra',
            'credits' => 3,
            'program_study_id' => $this->programStudy->id,
            'dosen_id' => $this->dosen->id,
        ];

        $response = $this->postJson('/api/v1/courses', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.course_id', 'CRS001');

        $this->assertDatabaseHas('courses', ['course_id' => 'CRS001']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/courses', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'course_id',
                'name',
                'credits',
                'program_study_id',
                'dosen_id',
            ]);
    }

    public function test_can_show_course(): void
    {
        $course = Course::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'dosen_id' => $this->dosen->id,
        ]);

        $response = $this->getJson("/api/v1/courses/{$course->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $course->id);
    }

    public function test_show_returns_404_for_invalid_course(): void
    {
        $response = $this->getJson('/api/v1/courses/99999');

        $response->assertNotFound();
    }

    public function test_can_update_course(): void
    {
        $course = Course::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'dosen_id' => $this->dosen->id,
        ]);

        $response = $this->putJson("/api/v1/courses/{$course->id}", [
            'name' => 'Updated Course',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'Updated Course');
    }

    public function test_can_delete_course(): void
    {
        $course = Course::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'dosen_id' => $this->dosen->id,
        ]);

        $response = $this->deleteJson("/api/v1/courses/{$course->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
