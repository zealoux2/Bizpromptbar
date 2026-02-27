<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\ProductTemplate;
use App\Models\ProductTemplateCategory;

class AddProduct extends Component
{
    use WithFileUploads;

    public $name;
    public $category_id;
    public $price;
    public $cost_price;
    public $quantity = 0;
    public $status = 'available';
    public $popularity = 'medium';
    public $image;

    public $categories = [];

    public $productTemplates = [];
    public $selectedTemplate = null;
    public $showUploadField = true;

    public function mount()
    {
        $bar = Auth::user()->bar;
 
        // Load all product templates
        $this->productTemplates = ProductTemplate::with('category')->get();

        $this->categories = ProductTemplateCategory::orderBy('name')->get();
    }

    protected $rules = [
        'name' => 'required|string|max:255',
    ];

    // When name changes, check for existing template
    public function updatedName($value)
    {
        $template = $this->productTemplates->firstWhere('name', $value);

        if ($template) {
            $this->selectedTemplate = $template;
            $this->category_id = $template->category_id;
            $this->showUploadField = false;
        } else {
            $this->selectedTemplate = null;
            $this->category_id = null;
            $this->showUploadField = true;
        }

        $this->resetErrorBag('name');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_template_categories,id',
            'popularity' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'quantity' => 'integer|min:0',
            'status' => 'required|in:available,unavailable',
            'image' => $this->showUploadField ? 'required|image|max:5120' : 'nullable',
        ]);

        $bar = Auth::user()->bar;

        // Check for duplicates in this bar
        $duplicate = Product::where('bar_id', $bar->id)
            ->where('name', $this->name)
            ->first();

        if ($duplicate) {
            $this->dispatch('show-duplicate-error', [
                'message' => 'A product with this name already exists in your inventory.'
            ]);
            return;
        }

        // Handle image
        if ($this->selectedTemplate) {
            $imagePath = $this->selectedTemplate->image_path;
        } else {
            $imagePath = $this->image->store("products/{$bar->id}", 'public');

        }

        // Save product for this bar
        Product::create([
            'bar_id' => $bar->id,
            'name' => $this->name,
            'category_id' => $this->category_id,
            'popularity' => $this->popularity,
            'price' => $this->price,
            'cost_price' => $this->cost_price,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'image' => $imagePath,
        ]);

        
        session()->flash('product_added', 'Product Added successfully!');

        // Use Livewire redirect
        $this->redirect(request()->header('referer') ?? route('dashboard.add-product'));
    }
 
    public function render()
    {
        return view('livewire.owner.add-product', [
            'productTemplates' => $this->productTemplates,
        ])->layout('components.layouts.ownerapp', ['title' => 'Add New Product']);
    }
}
