<?php

namespace App\Livewire\SuperAdmin\ProductTemplates;

use Livewire\Component;
use App\Models\ProductTemplate;

class Index extends Component
{
    public $confirmingDeleteId = null;

    protected $listeners = ['templateSaved' => '$refresh'];


    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        ProductTemplate::findOrFail($this->confirmingDeleteId)->delete();
        $this->confirmingDeleteId = null;
    }

    public $showFormModal = false;
    public $editingId = null;

    public function create()
    {
        $this->editingId = null;
    }

    public function edit($id)
    {
        $this->editingId = $id;
    }

    public function render()
    {
        return view('livewire.super-admin.product-templates.index', [
            'templates' => ProductTemplate::with('category')->get(),
        ])->layout('components.layouts.app.superadminheader', ['title' => 'Manage Product Templates']);
    }
}