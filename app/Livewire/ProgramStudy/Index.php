<?php

namespace App\Livewire\ProgramStudy;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProgramStudy;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $code = '';
    public $name = '';

    protected $rules = [
        'code' => 'required|string|max:50|unique:program_studies,code',
        'name' => 'required|string|max:255',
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

    public function openEdit(ProgramStudy $programStudy)
    {
        $this->editing = $programStudy;
        $this->code = $programStudy->code;
        $this->name = $programStudy->name;
        $this->showModal = true;
    }

    public function save()
    {
        if ($this->editing) {
            $this->validate([
                'code' => 'required|string|max:50|unique:program_studies,code,' . $this->editing->id,
                'name' => 'required|string|max:255',
            ]);
            $this->editing->update([
                'code' => $this->code,
                'name' => $this->name,
            ]);
            session()->flash('success', 'Program Study updated successfully.');
        } else {
            $this->validate();
            ProgramStudy::create([
                'code' => $this->code,
                'name' => $this->name,
            ]);
            session()->flash('success', 'Program Study created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(ProgramStudy $programStudy)
    {
        $programStudy->delete();
        session()->flash('success', 'Program Study deleted successfully.');
    }

    public function resetForm()
    {
        $this->editing = null;
        $this->code = '';
        $this->name = '';
        $this->resetValidation();
    }

    public function render()
    {
        $programStudies = ProgramStudy::query()
            ->where('name', 'like', "%{$this->search}%")
            ->orWhere('code', 'like', "%{$this->search}%")
            ->paginate(10);

        return view('livewire.program-study.index', compact('programStudies'));
    }
}
