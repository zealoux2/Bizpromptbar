<?php

namespace App\Livewire\SuperAdmin\ProductTemplates;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ProductTemplate;
use App\Models\ProductTemplateCategory;

class Form extends Component
{
    use WithFileUploads;

    public $templateId = null;
    public $name = '';
    public $category_id = null;
    public $description = '';
    public $image;
    public $existingImage;

    public $categories = []; // loaded in mount()
    public $newCategoryName;


    public function addNewCategory()
    {
        $this->validate([
            'newCategoryName' => 'required|string|max:255|unique:product_template_categories,name',
        ]);

        $category = \App\Models\ProductTemplateCategory::create([
            'name' => $this->newCategoryName,
        ]);

        $this->category_id = $category->id;
        $this->categories = \App\Models\ProductTemplateCategory::orderBy('name')->get();
        $this->newCategoryName = '';
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:product_template_categories,id',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ];

    public function mount($templateId = null)
    {
        $this->categories = ProductTemplateCategory::orderBy('name')->get();

        if ($templateId) {
            $template = ProductTemplate::findOrFail($templateId);
            $this->templateId = $template->id;
            $this->name = $template->name;
            $this->category_id = $template->category_id;
            $this->description = $template->description;
            $this->existingImage = $template->image_path;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'category_id' => $this->category_id,
            'description' => $this->description,
        ];

        if ($this->image && $this->category_id) {
            $data['image_path'] = $this->image->store("products/defaultProduct/{$this->category_id}", 'public');
        }

        ProductTemplate::updateOrCreate(
            ['id' => $this->templateId],
            $data
        );

        $this->dispatch('templateSaved');
        $this->reset(['name', 'category_id', 'description', 'image', 'existingImage']);
    }

    public function render()
    {
        return view('livewire.super-admin.product-templates.form')->layout('components.layouts.app.superadminheader', ['title' => 'Add Product Templates']);
    }
}