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
use App\Models\User;


class Checkout extends Component
{
    public $bar;
    public $cart = [];
    public $phone;
    public $special_note;
    public $payment = 'card';
    public $currency;

    public $table;
    public $staff;


    public function mount(Request $request)
    {
        $this->resolveBar($request);
        $this->initializeCart();
        $this->resolveCurrency();
        $this->resolveEntry();
        $this->handleEmptyCartRedirect();
    }


    protected function resolveBar(Request $request)
    {
        $subdomain = $request->route('barSubdomain');
        $this->bar = Bar::where('slug', $subdomain)->firstOrFail();
    }

    protected function initializeCart()
    {
        $this->cart = session('store_cart', []);
    }

    protected function resolveCurrency()
    {
        $this->currency = User::where('bar_id', $this->bar->id)->value('currency');
    }

    protected function resolveEntry()
    {
        $entry = session('store_entry');

        if (!$entry) return;

        if ($entry['type'] === 'table') {
            $this->table = TableQrCode::where('bar_id', $this->bar->id)
                ->where('unique_code', $entry['code'])
                ->first();
        }

        if ($entry['type'] === 'staff') {
            $this->staff = Staff::where('bar_id', $this->bar->id)
                ->where('unique_code', $entry['id'])
                ->first();
        }
    }

    protected function handleEmptyCartRedirect()
    {
        if (!empty($this->cart)) return;

        $entry = session('store_entry');

        if ($entry) {
            if ($entry['type'] === 'table') {
                return redirect()->route('store.table-link', [
                    'barSubdomain' => $this->bar->slug,
                    'code' => $entry['code']
                ]);
            }

            if ($entry['type'] === 'staff') {
                return redirect()->route('store.staff-link', [
                    'barSubdomain' => $this->bar->slug,
                    'id' => $entry['id']
                ]);
            }
        }

        return redirect()->route('store.home', $this->bar->slug);
    }


    public function confirmOrder()
    {
        if (empty($this->cart)) return;

        DB::transaction(function () {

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
                'payment_status' => $this->payment === 'card' ? 'paid' : 'unpaid',
                'payment_method' => $this->payment,
            ]);

            $grandTotal = 0;

            foreach ($this->cart as $item) {

                if (!isset($item['product_id'], $item['qty'])) {
                    abort(422, 'Invalid cart payload.');
                }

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

        session()->forget('store_cart');
        
        $this->cart = [];
        $this->dispatch('cartCleared');

        $entry = session('store_entry');
        
        $redirectUrl = route('store.home', $this->bar->slug);

        if ($entry) {

            if ($entry['type'] === 'table') {
                return redirect()->route('store.table-link', [
                    'barSubdomain' => $this->bar->slug,
                    'code' => $entry['code'],
                ]);
            }

            if ($entry['type'] === 'staff') {
                return redirect()->route('store.staff-link', [
                    'barSubdomain' => $this->bar->slug,
                    'id' => $entry['id'],
                ]);
            }
        }

        $this->dispatch('orderCompleted', [
            'redirect' => $redirectUrl
        ]);
    }


    public function render()
    {
        return view('livewire.store.checkout')
            ->layout('components.layouts.storeapp', ['title' => 'Checkout']);
    }
}
