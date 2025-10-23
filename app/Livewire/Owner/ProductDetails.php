<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class ProductDetails extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $productStatus = '';
    public $perPage = 25;

    public $viewMode = 'grouped';

    protected $queryString = ['search', 'productStatus', 'perPage', 'viewMode'];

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

    /**
     * Build base query for this bar
     */
    protected function baseQuery(): Builder
    {
        $user = Auth::user();
        $bar = $user->bar;

        // if no bar, return an empty query for Product
        if (!$bar) {
            return Product::query()->whereNull('id'); // yields empty
        }

        return Product::query()->where('bar_id', $bar->id);
    }

    /**
     * Get paginated products for the table view.
     */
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

    /**
     * Get grouped products collection (collection so groupBy works)
     * This is NOT paginated (used for category accordions).
     */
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

        // Get collection explicitly (so groupBy() is available)
        $collection = $query->orderBy('category')->orderBy('name')->get();

        // Group by category, fallback to 'Uncategorized' if null/empty
        return $collection->groupBy(function ($item) {
            return $item->category ?: 'Uncategorized';
        });
    }

    /**
     * Delete product (example action)
     */
    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if (!$product) {
            $this->dispatchBrowserEvent('notify', ['type' => 'error', 'message' => 'Product not found.']);
            return;
        }

        $product->delete();
        $this->dispatchBrowserEvent('notify', ['type' => 'success', 'message' => 'Product deleted.']);
        $this->resetPage();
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
