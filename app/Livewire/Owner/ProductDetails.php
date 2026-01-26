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
        $user = Auth::user();
        $bar = $user->bar;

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
                SUM(status = 'available') as available,
                SUM(status = 'unavailable') as unavailable
            ")
            ->first();
    }


    public function getPaginatedProductsProperty()
    {
        $query = $this->baseQuery();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->productStatus) {
            // assuming status values 'available' / 'unavailable' (or 'finished')
            $query->where('status', $this->productStatus);
        }

        $query->orderBy('category')->orderBy('name');

        return $query->paginate((int) $this->perPage);
    }

    public function getGroupedProductsProperty()
    {
        $query = $this->baseQuery();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->productStatus) {
            $query->where('status', $this->productStatus);
        }


        $collection = $query->orderBy('category')->orderBy('name')->get();

        // Group by category, fallback to 'Uncategorized' if null/empty
        return $collection->groupBy(function ($item) {
            return $item->category ?: 'Uncategorized';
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

        // Use Livewire redirect
        $this->redirect(request()->header('referer') ?? route('owner.product-details'));
        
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
