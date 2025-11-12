<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Bar;
use App\Models\Staff;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreHome extends Component
{
    public $bar;
    public $staff;
    public $categories;

    public $products; // ✅ All products
    public $popularProducts; // ✅ Popular only
    public $filteredProducts; // ✅ What is displayed right now

    public $activeCategory = 'Popular Drinks';

    public function mount(Request $request)
    {
        $subdomain = $request->route('barSubdomain');
        $this->bar = Bar::where('slug', $subdomain)->firstOrFail();

        if (strtolower($this->bar->bar_status) !== 'active') {
            abort(403, 'This store is currently inactive.');
        }

        if ($request->route('id')) {
            $staffCode = strtoupper($request->route('id'));
            $this->staff = $this->bar->staff()
                ->whereRaw('UPPER(unique_code) = ?', [$staffCode])
                ->whereIn('status', ['active', 'Active', 1])
                ->firstOrFail();
        }

        $this->products = Product::where('bar_id', $this->bar->id)
            ->where('status', 'available')
            ->get();

        $this->popularProducts = $this->products->where('popularity', 'high');

        $this->categories = $this->products->pluck('category')->unique()->values();

        $this->filteredProducts = $this->popularProducts;
    }

    public function setCategory($category)
    {
        $this->activeCategory = $category;

        $this->filteredProducts = ($category === 'Popular Drinks')
            ? $this->popularProducts
            : $this->products->where('category', $category);
    }

    public function render()
    {
        return view('livewire.store.store-home')
            ->layout('components.layouts.storeapp');
    }
}
