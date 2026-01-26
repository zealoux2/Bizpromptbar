<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductCategory;

class EditProduct extends Component
{
    use WithFileUploads;

    public $product;
    public $name, $category, $price, $cost_price, $popularity, $quantity, $status, $image;
    public $categories = [];
    public $existingImage;

    public function mount($id)
    {
        $bar = Auth::user()->bar;

        $this->product = Product::where('bar_id', $bar->id)->findOrFail($id);
        $this->categories = $bar ? $bar->categories()->pluck('name')->toArray() : [];

        // Preload product data
        $this->name = $this->product->name;
        $this->category = $this->product->category;
        $this->price = $this->product->price;
        $this->cost_price = $this->product->cost_price;
        $this->popularity = $this->product->popularity;
        $this->quantity = $this->product->quantity;
        $this->status = $this->product->status;
        $this->existingImage = $this->product->image;
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'category' => 'required|string',
        'price' => 'required|numeric|min:0',
        'cost_price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:0',
        'status' => 'required|string',
        'image' => 'nullable|image|max:5120', // 5MB
    ];

    public function updateProduct()
    {
        $this->validate();

        $bar = Auth::user()->bar;

        $duplicate = Product::where('bar_id', $bar->id)
            ->where('name', $this->name)
            ->where('id', '!=', $this->product->id)
            ->exists();

        if ($duplicate) {
            $this->addError('name', 'A product with this name already exists in your inventory.');
            return;
        }

        $imagePath = $this->existingImage;
        if ($this->image) {
            $imagePath = $this->image->store('products', 'public');
        }

        $this->product->update([
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price,
            'cost_price' => $this->cost_price,
            'popularity' => $this->popularity,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'image' => $imagePath,
        ]);

        $this->dispatch('product-updated', [
            'message' => 'Product updated successfully!'
        ]);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function render()
    {

        return view('livewire.owner.edit-product', [
            'categories' => $this->categories,
        ])->layout('components.layouts.ownerapp', ['title' => 'Edit Product']);
    }
}
