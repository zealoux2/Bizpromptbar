<?php

namespace App\Livewire\SuperAdmin\ProductTemplateCategories;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProductTemplateCategory;

class Index extends Component
{
    use WithPagination;

    public $confirmingDeleteId = null;
    public $showFormModal = false;
    public $editingId = null;

    protected $listeners = ['categorySaved' => '$refresh'];

    public function create()
    {
        $this->editingId = null;
        $this->showFormModal = true;
    }

    public function edit($id)
    {
        $this->editingId = $id;
        $this->showFormModal = true;
    }

    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        ProductTemplateCategory::findOrFail($this->confirmingDeleteId)->delete();
        $this->confirmingDeleteId = null;
    }

    public function render()
    {
        return view('livewire.super-admin.product-template-categories.index', [
            'categories' => ProductTemplateCategory::paginate(15),
        ])->layout('components.layouts.app.superadminheader', [
            'title' => 'Manage Product Template Categories'
        ]);
    }
}
