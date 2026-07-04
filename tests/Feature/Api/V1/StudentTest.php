<?php

namespace Tests\Feature\Api\V1;

use App\Models\AcademicYear;
use App\Models\ProgramStudy;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected ProgramStudy $programStudy;
    protected AcademicYear $academicYear;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
        $this->programStudy = ProgramStudy::factory()->create();
        $this->academicYear = AcademicYear::factory()->create();
    }

    public function test_can_list_students(): void
    {
        Student::factory()->count(3)->create([
            'program_study_id' => $this->programStudy->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $response = $this->getJson('/api/v1/students');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_student(): void
    {
        $data = [
            'student_id' => 'NIM001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'gender' => 'male',
            'program_study_id' => $this->programStudy->id,
            'academic_year_id' => $this->academicYear->id,
        ];

        $response = $this->postJson('/api/v1/students', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.student_id', 'NIM001');

        $this->assertDatabaseHas('students', ['student_id' => 'NIM001']);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/students', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'student_id',
                'first_name',
                'last_name',
                'email',
                'gender',
                'program_study_id',
                'academic_year_id',
            ]);
    }

    public function test_can_show_student(): void
    {
        $student = Student::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $response = $this->getJson("/api/v1/students/{$student->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $student->id);
    }

    public function test_show_returns_404_for_invalid_student(): void
    {
        $response = $this->getJson('/api/v1/students/99999');

        $response->assertNotFound();
    }

    public function test_can_update_student(): void
    {
        $student = Student::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $response = $this->putJson("/api/v1/students/{$student->id}", [
            'first_name' => 'Updated',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.first_name', 'Updated');
    }

    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create([
            'program_study_id' => $this->programStudy->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $response = $this->deleteJson("/api/v1/students/{$student->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
