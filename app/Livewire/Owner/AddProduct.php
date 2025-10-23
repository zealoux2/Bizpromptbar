<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class AddProduct extends Component
{
    use WithFileUploads;

    public $name;
    public $category;
    public $price;
    public $cost_price;
    public $quantity = 0;
    public $status = 'available';
    public $image;
    public $categories = [];

    public function mount()
    {
        $bar = Auth::user()->bar;
        $this->categories = $bar ? $bar->categories()->pluck('name')->toArray() : [];
    }

    protected $rules = [
        'name' => 'required|string|max:255',
    ];

    public function updatedName($value)
    {
        $bar = Auth::user()->bar;
        if ($bar && Product::where('bar_id', $bar->id)->where('name', $value)->exists()) {
            $this->addError('name', 'A product with this name already exists in your inventory.');

            // Optional: Instead of adding a new one, redirect to edit page
            $existing = Product::where('bar_id', $bar->id)->where('name', $value)->first();
            return redirect()->route('dashboard.edit_product_details', $existing->id)->with('success', 'Product already exists. You can edit it here.');
        } else {
            $this->resetErrorBag('name');
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:available,unavailable',
            'image' => 'nullable|image|max:5120', // 5MB max
        ]);


        $bar = Auth::user()->bar;

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('products', 'public');
        }

        Product::create([
            'bar_id' => $bar->id,
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price,
            'cost_price' => $this->cost_price,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');

        $this->reset(['name', 'category', 'price', 'cost_price', 'quantity', 'status', 'image']);
    }

    public function render()
    {
        return view('livewire.owner.add-product', [
            'categories' => $this->categories,
        ])->layout('components.layouts.ownerapp', ['title' => 'Add New Product']);
    }
}
