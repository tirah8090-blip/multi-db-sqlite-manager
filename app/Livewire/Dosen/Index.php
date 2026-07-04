<?php

namespace App\Livewire\Dosen;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Dosen;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $dosen_id = '';
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $nidn = '';
    public $phone = '';
    public $address = '';

    protected $rules = [
        'dosen_id' => 'required|string|max:255|unique:dosens,dosen_id',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'nidn' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:255',
        'address' => 'nullable|string',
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
        $dosen = Dosen::findOrFail($id);
        $this->editing = $dosen;
        $this->dosen_id = $dosen->dosen_id;
        $this->first_name = $dosen->first_name;
        $this->last_name = $dosen->last_name;
        $this->email = $dosen->email;
        $this->nidn = $dosen->nidn;
        $this->phone = $dosen->phone;
        $this->address = $dosen->address;
        $this->showModal = true;
    }

    public function save()
    {
        if ($this->editing) {
            $this->validate([
                'dosen_id' => 'required|string|max:255',
                'first_name' => $this->rules['first_name'],
                'last_name' => $this->rules['last_name'],
                'email' => $this->rules['email'],
                'nidn' => $this->rules['nidn'],
                'phone' => $this->rules['phone'],
                'address' => $this->rules['address'],
            ]);

            $this->editing->update([
                'dosen_id' => $this->dosen_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'nidn' => $this->nidn,
                'phone' => $this->phone,
                'address' => $this->address,
            ]);
            session()->flash('success', 'Dosen updated.');
        } else {
            $this->validate();

            Dosen::create([
                'dosen_id' => $this->dosen_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'nidn' => $this->nidn,
                'phone' => $this->phone,
                'address' => $this->address,
            ]);
            session()->flash('success', 'Dosen created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete($id)
    {
        Dosen::findOrFail($id)->delete();
        session()->flash('success', 'Dosen deleted.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editing = null;
        $this->dosen_id = '';
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->nidn = '';
        $this->phone = '';
        $this->address = '';
        $this->resetValidation();
    }

    public function render()
    {
        $dosens = Dosen::query()
            ->when($this->search, fn ($q) => $q->where('first_name', 'like', "%{$this->search}%")
                ->orWhere('last_name', 'like', "%{$this->search}%")
                ->orWhere('dosen_id', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('nidn', 'like', "%{$this->search}%"))
            ->paginate(10);

        return view('livewire.dosen.index', compact('dosens'));
    }
}
