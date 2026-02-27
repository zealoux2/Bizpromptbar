<?php

namespace App\Livewire\SuperAdmin\ProductTemplateCategories;

use Livewire\Component;
use App\Models\ProductTemplateCategory;

class Form extends Component
{
    public $categoryId = null;
    public $name = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:product_template_categories,name',
    ];

    public function mount($categoryId = null)
    {
        if ($categoryId) {
            $category = ProductTemplateCategory::findOrFail($categoryId);
            $this->categoryId = $category->id;
            $this->name = $category->name;
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:product_template_categories,name,' . $this->categoryId,
        ]);

        ProductTemplateCategory::updateOrCreate(
            ['id' => $this->categoryId],
            ['name' => $this->name]
        );

        $this->dispatch('categorySaved');
        $this->reset(['name', 'categoryId']);
    }

    public function render()
    {
        return view('livewire.super-admin.product-template-categories.form')
        ->layout('components.layouts.app.superadminheader', ['title' => 'Manage Product Template Categories']);
    }
}
