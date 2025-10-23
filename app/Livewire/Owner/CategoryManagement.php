<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;

class CategoryManagement extends Component
{
    public $categories;
    public $newCategory = '';
    public $editingCategoryId = null;
    public $editingName = '';

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $bar = Auth::user()->bar;
        $this->categories = $bar ? $bar->categories()->latest()->get() : collect();
    }

    public function addCategory()
    {
        $bar = Auth::user()->bar;

        $this->validate([
            'newCategory' => 'required|string|max:255',
        ]);

        if ($bar) {
            ProductCategory::create([
                'bar_id' => $bar->id,
                'name' => $this->newCategory,
            ]);
        }

        $this->newCategory = '';
        $this->loadCategories();
        session()->flash('success', 'Category added successfully!');
    }

    public function editCategory($id)
    {
        $category = ProductCategory::find($id);
        $this->editingCategoryId = $id;
        $this->editingName = $category->name;
    }

    public function updateCategory()
    {
        $this->validate([
            'editingName' => 'required|string|max:255',
        ]);

        $category = ProductCategory::find($this->editingCategoryId);
        $category->update(['name' => $this->editingName]);

        $this->editingCategoryId = null;
        $this->editingName = '';
        $this->loadCategories();
        session()->flash('success', 'Category updated successfully!');
    }

    public function deleteCategory($id)
    {
        ProductCategory::find($id)?->delete();
        $this->loadCategories();
        session()->flash('success', 'Category deleted successfully!');
    }

    public function render()
    {
        return view('livewire.owner.category-management')
            ->layout('components.layouts.ownerapp', ['title' => 'Product Category Management']);
    }
}
