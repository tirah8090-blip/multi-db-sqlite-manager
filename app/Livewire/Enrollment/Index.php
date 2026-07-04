<?php

namespace App\Livewire\Enrollment;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $student_id = '';
    public $course_id = '';
    public $grade = '';
    public $status = 'enrolled';

    protected $rules = [
        'student_id' => 'required|exists:students,id',
        'course_id' => 'required|exists:courses,id',
        'grade' => 'nullable|string|max:10',
        'status' => 'required|in:enrolled,completed,dropped',
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(Enrollment $enrollment)
    {
        $this->editing = $enrollment;
        $this->student_id = $enrollment->student_id;
        $this->course_id = $enrollment->course_id;
        $this->grade = $enrollment->grade;
        $this->status = $enrollment->status;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'student_id' => $this->student_id,
            'course_id' => $this->course_id,
            'grade' => $this->grade ?: null,
            'status' => $this->status,
        ];

        if ($this->editing) {
            $this->editing->update($data);
            session()->flash('success', 'Enrollment updated successfully.');
        } else {
            Enrollment::create($data);
            session()->flash('success', 'Enrollment created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Enrollment $enrollment)
    {
        $enrollment->delete();
        session()->flash('success', 'Enrollment deleted successfully.');
    }

    public function resetForm()
    {
        $this->editing = null;
        $this->student_id = '';
        $this->course_id = '';
        $this->grade = '';
        $this->status = 'enrolled';
        $this->resetValidation();
    }

    public function render()
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->whereHas('student', fn ($q) => $q->where('first_name', 'like', "%{$this->search}%"))
            ->orWhereHas('student', fn ($q) => $q->where('last_name', 'like', "%{$this->search}%"))
            ->orWhereHas('course', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->paginate(10);

        $students = Student::all();
        $courses = Course::all();

        return view('livewire.enrollment.index', compact('enrollments', 'students', 'courses'));
    }
}
