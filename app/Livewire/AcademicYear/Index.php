<?php

namespace App\Livewire\AcademicYear;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AcademicYear;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $year = '';
    public $semester = 'Ganjil';
    public $is_active = false;

    protected $rules = [
        'year' => 'required|string|max:20',
        'semester' => 'required|string|max:20',
        'is_active' => 'boolean',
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

    public function openEdit(AcademicYear $academicYear)
    {
        $this->editing = $academicYear;
        $this->year = $academicYear->year;
        $this->semester = $academicYear->semester;
        $this->is_active = $academicYear->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'year' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'is_active' => 'boolean',
        ];

        if ($this->editing) {
            $rules['year'] .= '|unique:academic_years,year,' . $this->editing->id . ',id,semester,' . $this->semester;
        } else {
            $rules['year'] .= '|unique:academic_years,year,NULL,id,semester,' . $this->semester;
        }

        $this->validate($rules);

        $data = [
            'year' => $this->year,
            'semester' => $this->semester,
            'is_active' => $this->is_active,
        ];

        if ($this->editing) {
            $this->editing->update($data);
            session()->flash('success', 'Academic Year updated successfully.');
        } else {
            AcademicYear::create($data);
            session()->flash('success', 'Academic Year created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleActive(AcademicYear $academicYear)
    {
        if ($academicYear->is_active) {
            $academicYear->update(['is_active' => false]);
        } else {
            AcademicYear::where('id', '!=', $academicYear->id)->update(['is_active' => false]);
            $academicYear->update(['is_active' => true]);
        }
        session()->flash('success', 'Academic Year status updated.');
    }

    public function delete(AcademicYear $academicYear)
    {
        $academicYear->delete();
        session()->flash('success', 'Academic Year deleted successfully.');
    }

    public function resetForm()
    {
        $this->editing = null;
        $this->year = '';
        $this->semester = 'Ganjil';
        $this->is_active = false;
        $this->resetValidation();
    }

    public function render()
    {
        $academicYears = AcademicYear::query()
            ->where('year', 'like', "%{$this->search}%")
            ->orWhere('semester', 'like', "%{$this->search}%")
            ->paginate(10);

        return view('livewire.academic-year.index', compact('academicYears'));
    }
}
