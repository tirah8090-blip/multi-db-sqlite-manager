<?php

namespace App\Livewire\Course;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;
use App\Models\ProgramStudy;
use App\Models\Dosen;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $course_id = '';
    public $name = '';
    public $credits = '';
    public $program_study_id = '';
    public $dosen_id = '';

    protected $rules = [
        'course_id' => 'required|string|max:50|unique:courses,course_id',
        'name' => 'required|string|max:255',
        'credits' => 'required|integer|min:1|max:6',
        'program_study_id' => 'required|exists:program_studies,id',
        'dosen_id' => 'required|exists:dosens,id',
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

    public function openEdit(Course $course)
    {
        $this->editing = $course;
        $this->course_id = $course->course_id;
        $this->name = $course->name;
        $this->credits = $course->credits;
        $this->program_study_id = $course->program_study_id;
        $this->dosen_id = $course->dosen_id;
        $this->showModal = true;
    }

    public function save()
    {
        if ($this->editing) {
            $this->validate([
                'course_id' => 'required|string|max:50|unique:courses,course_id,' . $this->editing->id,
                'name' => 'required|string|max:255',
                'credits' => 'required|integer|min:1|max:6',
                'program_study_id' => 'required|exists:program_studies,id',
                'dosen_id' => 'required|exists:dosens,id',
            ]);
            $this->editing->update([
                'course_id' => $this->course_id,
                'name' => $this->name,
                'credits' => $this->credits,
                'program_study_id' => $this->program_study_id,
                'dosen_id' => $this->dosen_id,
            ]);
            session()->flash('success', 'Course updated successfully.');
        } else {
            $this->validate();
            Course::create([
                'course_id' => $this->course_id,
                'name' => $this->name,
                'credits' => $this->credits,
                'program_study_id' => $this->program_study_id,
                'dosen_id' => $this->dosen_id,
            ]);
            session()->flash('success', 'Course created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Course $course)
    {
        $course->delete();
        session()->flash('success', 'Course deleted successfully.');
    }

    public function resetForm()
    {
        $this->editing = null;
        $this->course_id = '';
        $this->name = '';
        $this->credits = '';
        $this->program_study_id = '';
        $this->dosen_id = '';
        $this->resetValidation();
    }

    public function render()
    {
        $courses = Course::with(['programStudy', 'dosen'])
            ->where('name', 'like', "%{$this->search}%")
            ->orWhere('course_id', 'like', "%{$this->search}%")
            ->paginate(10);

        $programStudies = ProgramStudy::all();
        $dosens = Dosen::all();

        return view('livewire.course.index', compact('courses', 'programStudies', 'dosens'));
    }
}
