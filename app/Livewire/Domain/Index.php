<?php

namespace App\Livewire\Domain;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Domain;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editing = null;
    public $slug = '';
    public $display_name = '';
    public $status = 'active';

    protected $rules = [
        'slug' => 'required|string|max:255|unique:domains,slug',
        'display_name' => 'required|string|max:255',
        'status' => 'required|in:active,inactive',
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
        $domain = Domain::findOrFail($id);
        $this->editing = $domain;
        $this->slug = $domain->slug;
        $this->display_name = $domain->display_name;
        $this->status = $domain->status;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editing) {
            $this->rules['slug'] = 'required|string|max:255';
            $this->validateOnly('slug');

            $this->editing->update([
                'display_name' => $this->display_name,
                'status' => $this->status,
            ]);
            session()->flash('success', 'Domain updated.');
        } else {
            Domain::create([
                'slug' => $this->slug,
                'display_name' => $this->display_name,
                'status' => $this->status,
                'created_by' => auth()->id(),
            ]);
            session()->flash('success', 'Domain created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete($id)
    {
        Domain::findOrFail($id)->delete();
        session()->flash('success', 'Domain deleted.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editing = null;
        $this->slug = '';
        $this->display_name = '';
        $this->status = 'active';
        $this->resetValidation();
    }

    public function render()
    {
        $domains = Domain::query()
            ->when($this->search, fn ($q) => $q->where('display_name', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%"))
            ->paginate(10);

        return view('livewire.domain.index', compact('domains'));
    }
}
