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
    
    public $staff = null;
    public $table = null;

    public $categories;

    public $products;
    public $popularProducts;
    // public $filteredProducts;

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

    public function submitCart(array $items)
    {
        if (empty($items)) abort(400, 'Cart is empty.');

        DB::transaction(function () use ($items) {

            $existingOrder = Order::where('bar_id', $this->bar->id)
                ->where('table_id', $this->table?->id)
                ->where('status', '!=', 'completed')
                ->whereNotNull('staff_id')
                ->latest()
                ->lockForUpdate()
                ->first();

            $order = Order::create([
                'bar_id' => $this->bar->id,
                'staff_id' => $existingOrder?->staff_id,
                'table_id' => $this->table?->id,
                'type' => 'online',
                'total_amount' => 0,
                'amount_remitted' => 0,
                'profit' => 0,
                'loss' => 0,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => null,
            ]);

            $grandTotal = 0;

            foreach ($items as $item) {

                if (!isset($item['product_id'], $item['qty'])) abort(422, 'Invalid cart payload.');

                $product = Product::where('id', $item['product_id'])
                    ->where('bar_id', $this->bar->id)
                    ->where('status', 'available')
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = max(1, (int) $item['qty']);
                $price = $product->price;
                $subtotal = $price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $grandTotal += $subtotal;
            }

            $order->update(['total_amount' => $grandTotal]);
        });

        $this->dispatch('orderPlaced');
    }


    // public function setCategory($category)
    // {
    //     $this->activeCategory = $category;

    //     $this->filteredProducts = ($category === 'Popular Drinks')
    //         ? $this->popularProducts
    //         : $this->products->where('category', $category);
    // }

    public function render()
    {
        return view('livewire.store.store-home')
            ->layout('components.layouts.storeapp');
    }
}
