<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On; 
use Illuminate\Support\Facades\Storage;

class ProductDetails extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    

    public $search = '';
    public $productStatus = '';
    public $perPage = 25;

    public $viewMode = 'grouped';

    protected $queryString = ['search', 'productStatus', 'perPage', 'viewMode'];

    public array $selectedProducts = [];
    public bool $selectAll = false;

    

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedProductStatus()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    protected function baseQuery(): Builder
    {
        $bar = auth()->user()?->bar;

        if (!$bar) {
            return Product::query()->whereNull('id');
        }

        return Product::query()->where('bar_id', $bar->id);
    }

    public function getStatsProperty()
    {
        $bar = Auth::user()->bar;

        if (!$bar) {
            return (object) [
                'total' => 0,
                'available' => 0,
                'unavailable' => 0,
            ];
        }

        return Product::where('bar_id', $bar->id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available,
                SUM(CASE WHEN status = 'unavailable' THEN 1 ELSE 0 END) as unavailable
            ")
            ->first();
    }

    protected function filteredQuery()
    {
        $query = $this->baseQuery()->with('productcategory');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                ->orWhereHas('productcategory', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->productStatus) {
            $query->where('status', $this->productStatus);
        }

        return $query;
    }


    public function getPaginatedProductsProperty()
    {
        return $this->filteredQuery()
            ->leftJoin('product_template_categories as c', 'products.category_id', '=', 'c.id')
            ->orderBy('c.name')
            ->orderBy('products.name')
            ->select('products.*')
            ->paginate((int) $this->perPage);
    }

    public function getGroupedProductsProperty()
    {
        $collection = $this->filteredQuery()
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return $collection->groupBy(function ($item) {
            return $item->productcategory?->name ?? 'Uncategorized';
        });
    }

    #[On('delete-product-confirmed')]
    public function deleteProductConfirmed($productId)
    {
        $bar = auth()->user()->bar;
        $product = Product::where('id', $productId)
                          ->where('bar_id', $bar->id)
                          ->first();

        if (!$product) {
            $this->dispatch('notify', type: 'error', message: 'Product not found.');
            return;
        }

        if ($product->image && Storage::disk('public')->exists(str_replace('storage/', '', $product->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $product->image));
        }

        $product->delete();
        
        session()->flash('deleted', 'Product deleted successfully!');

        $this->resetPage();

        // Use Livewire redirect
        $this->redirect(request()->header('referer') ?? route('dashboard.product-details'));
        
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedProducts = $this->paginatedProducts
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedProducts = [];
        }
    }


    public function deleteSelected()
    {
        if (empty($this->selectedProducts)) {
            return;
        }

        $barId = auth()->user()->bar->id;

        $products = Product::whereIn('id', $this->selectedProducts)
            ->where('bar_id', $barId)
            ->get();

        foreach ($products as $product) {
            if ($product->image && Storage::disk('public')->exists(str_replace('storage/', '', $product->image))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $product->image));
            }
        }

        Product::whereIn('id', $this->selectedProducts)
            ->where('bar_id', $barId)
            ->delete();

        $this->reset(['selectedProducts', 'selectAll']);

        session()->flash('success', 'Selected products deleted.'); 

        $this->resetPage();

        $this->redirect(request()->header('referer') ?? route('dashboard.product-details'));
    }





    public function render()
    {
        return view('livewire.owner.product-details', [
            'getallproductdetails' => $this->paginatedProducts, // paginated for the table
            'groupedProducts' => $this->groupedProducts,       // collection grouped by category
        ])
        ->layout('components.layouts.ownerapp', ['title' => 'Owner Prodcut Details']);
    }
}
