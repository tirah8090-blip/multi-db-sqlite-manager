<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Student;
use App\Models\ProgramStudy;
use App\Models\AcademicYear;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $student_id = '';
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $gender = 'male';
    public $phone = '';
    public $address = '';
    public $program_study_id = '';
    public $academic_year_id = '';

    protected $rules = [
        'student_id' => 'required|string|max:255|unique:students,student_id',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'gender' => 'required|in:male,female',
        'phone' => 'nullable|string|max:255',
        'address' => 'nullable|string',
        'program_study_id' => 'required|exists:program_studies,id',
        'academic_year_id' => 'required|exists:academic_years,id',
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

    public function openEdit($id)
    {
        $student = Student::findOrFail($id);
        $this->editing = $student;
        $this->student_id = $student->student_id;
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->email = $student->email;
        $this->gender = $student->gender;
        $this->phone = $student->phone;
        $this->address = $student->address;
        $this->program_study_id = $student->program_study_id;
        $this->academic_year_id = $student->academic_year_id;
        $this->showModal = true;
    }

    public function save()
    {
        if ($this->editing) {
            $this->validate([
                'student_id' => 'required|string|max:255',
                'first_name' => $this->rules['first_name'],
                'last_name' => $this->rules['last_name'],
                'email' => $this->rules['email'],
                'gender' => $this->rules['gender'],
                'phone' => $this->rules['phone'],
                'address' => $this->rules['address'],
                'program_study_id' => $this->rules['program_study_id'],
                'academic_year_id' => $this->rules['academic_year_id'],
            ]);

            $this->editing->update([
                'student_id' => $this->student_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'gender' => $this->gender,
                'phone' => $this->phone,
                'address' => $this->address,
                'program_study_id' => $this->program_study_id,
                'academic_year_id' => $this->academic_year_id,
            ]);
            session()->flash('success', 'Student updated.');
        } else {
            $this->validate();

            Student::create([
                'student_id' => $this->student_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'gender' => $this->gender,
                'phone' => $this->phone,
                'address' => $this->address,
                'program_study_id' => $this->program_study_id,
                'academic_year_id' => $this->academic_year_id,
            ]);
            session()->flash('success', 'Student created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete($id)
    {
        Student::findOrFail($id)->delete();
        session()->flash('success', 'Student deleted.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editing = null;
        $this->student_id = '';
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->gender = 'male';
        $this->phone = '';
        $this->address = '';
        $this->program_study_id = '';
        $this->academic_year_id = '';
        $this->resetValidation();
    }

    public function render()
    {
        $students = Student::with(['programStudy', 'academicYear'])
            ->when($this->search, function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('student_id', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->paginate(10);

        $programStudies = ProgramStudy::orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('year')->orderByDesc('semester')->get();

        return view('livewire.student.index', compact('students', 'programStudies', 'academicYears'));
    }
}
