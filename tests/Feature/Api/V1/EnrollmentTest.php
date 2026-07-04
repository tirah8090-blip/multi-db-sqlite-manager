<?php

namespace Tests\Feature\Api\V1;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Dosen;
use App\Models\Enrollment;
use App\Models\ProgramStudy;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Student $student;
    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        $programStudy = ProgramStudy::factory()->create();
        $academicYear = AcademicYear::factory()->create();
        $dosen = Dosen::factory()->create();

        $this->student = Student::factory()->create([
            'program_study_id' => $programStudy->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $this->course = Course::factory()->create([
            'program_study_id' => $programStudy->id,
            'dosen_id' => $dosen->id,
        ]);
    }

    public function test_can_list_enrollments(): void
    {
        // Create 3 separate students (each needs unique student+course pair)
        $programStudy = ProgramStudy::first();
        $academicYear = AcademicYear::first();

        $student1 = Student::factory()->create(['program_study_id' => $programStudy->id, 'academic_year_id' => $academicYear->id]);
        $student2 = Student::factory()->create(['program_study_id' => $programStudy->id, 'academic_year_id' => $academicYear->id]);
        $student3 = Student::factory()->create(['program_study_id' => $programStudy->id, 'academic_year_id' => $academicYear->id]);

        Enrollment::factory()->create(['student_id' => $student1->id, 'course_id' => $this->course->id]);
        Enrollment::factory()->create(['student_id' => $student2->id, 'course_id' => $this->course->id]);
        Enrollment::factory()->create(['student_id' => $student3->id, 'course_id' => $this->course->id]);

        $response = $this->getJson('/api/v1/enrollments');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_enrollment(): void
    {
        $data = [
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
        ];

        $response = $this->postJson('/api/v1/enrollments', $data);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.student.id', $this->student->id)
            ->assertJsonPath('data.course.id', $this->course->id);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }

    public function test_create_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/enrollments', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['student_id', 'course_id']);
    }

    public function test_can_show_enrollment(): void
    {
        $enrollment = Enrollment::factory()->create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $response = $this->getJson("/api/v1/enrollments/{$enrollment->id}");

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $enrollment->id);
    }

    public function test_show_returns_404_for_invalid_enrollment(): void
    {
        $response = $this->getJson('/api/v1/enrollments/99999');

        $response->assertNotFound();
    }

    public function test_can_update_enrollment(): void
    {
        $enrollment = Enrollment::factory()->create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $response = $this->putJson("/api/v1/enrollments/{$enrollment->id}", [
            'grade' => 'A',
            'status' => 'completed',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.grade', 'A')
            ->assertJsonPath('data.status', 'completed');
    }

    public function test_can_delete_enrollment(): void
    {
        $enrollment = Enrollment::factory()->create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $response = $this->deleteJson("/api/v1/enrollments/{$enrollment->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('enrollments', ['id' => $enrollment->id]);
    }
}
