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
    public $products;
    public $popularProduct;

    public function mount(Request $request, $id = null)
    {
        $subdomain = $request->route('barSubdomain');

        $this->bar = Bar::where('slug', $subdomain)->first();

        if (!$this->bar) {
            abort(404, 'Bar not found.');
        }

        if (strtolower($this->bar->bar_status) !== 'active') {
            abort(403, 'This store is currently inactive.');
        }

        
        if ($request->route('id')) {
            $staffCode = strtoupper($request->route('id'));

            $this->staff = $this->bar->staff()
                ->whereRaw('UPPER(unique_code) = ?', [$staffCode])
                ->whereIn('status', ['active', 'Active', 1])
                ->first();

            if (!$this->staff) {
                abort(403, 'This staff account is inactive or invalid.');
            }
        }

        $this->products = Product::where('bar_id', $this->bar->id)
            ->where('status', 'available')
            ->get();

        $this->popularProduct = Product::where('bar_id', $this->bar->id)
            ->where('status', 'available')
            ->where('popularity', 'high')
            ->get();

        $this->categories = $this->products->pluck('category')->unique()->values();

    }

    public function render()
    {
        return view('livewire.store.store-home', [
            'bar' => $this->bar,
            'staff' => $this->staff,
            'categories' => $this->categories,
            'popularProducts' => $this->popularProduct,
        ])->layout('components.layouts.storeapp');
    }
}
