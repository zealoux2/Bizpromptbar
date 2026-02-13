<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Bar;
use App\Models\Staff;
use App\Models\TableQrCode;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;

class StoreHome extends Component
{
    public $bar;
    public $barSubdomain;
    
    public $staff = null;
    public $table = null;

    public $categories;

    public $products;
    public $popularProducts;
    public $cart = [];
    // public $filteredProducts;

    public $activeCategory = 'Popular Drinks';

    public function mount(Request $request)
    {
        $this->barSubdomain = $request->route('barSubdomain');
        $subdomain = $this->barSubdomain;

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

            session([
                'store_entry' => [
                    'type' => 'staff',
                    'id' => $staffCode,
                ]
            ]);

            $sessionKey = 'staff_scanned_' . $this->staff->id;

            if (!session()->has($sessionKey)) {

                $this->staff->increment('scans_total');
                $this->staff->increment('scans_today');

                $this->staff->update([
                    'last_scanned_at' => now(),
                ]);

                session()->put($sessionKey, true);
            }
        }

        // TABLE QR 
        if ($request->routeIs('store.table-link')) {
            $tableCode = strtoupper($request->route('code'));

            $this->table = TableQrCode::where('bar_id', $this->bar->id)
                ->where('unique_code', $tableCode)
                ->whereIn('status', ['active', 'Active', 1])
                ->firstOrFail();

            session([
                'store_entry' => [
                    'type' => 'table',
                    'code' => $tableCode,
                ]
            ]);

            $sessionKey = 'table_scanned_' . $this->table->id;

            if (!session()->has($sessionKey)) {

                $this->table->increment('scans_total');
                $this->table->increment('scans_today');

                $this->table->update([
                    'last_scanned_at' => now(),
                ]);

                session()->put($sessionKey, true);
            }
        }


        $this->products = Product::where('bar_id', $this->bar->id)
            ->where('status', 'available')
            ->get();

        $this->popularProducts = $this->products->where('popularity', 'high');

        $this->categories = $this->products->pluck('category')->unique()->values();

        $this->filteredProducts = $this->popularProducts;
    }


    public function setCart(array $items)
    {
        session(['store_cart' => $items]);
        $this->cart = $items;
    }

    public function redirectToCheckout()
    {
        session(['store_cart' => $this->cart]);
        return redirect()->route('store.checkout', $this->bar->slug);
    }

    protected function initializeCart()
    {
        $this->cart = session('store_cart', []);
    }


    public function render()
    {
        return view('livewire.store.store-home')
            ->layout('components.layouts.storeapp');
    }
}
