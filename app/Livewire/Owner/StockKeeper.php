<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\Staff;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class StockKeeper extends Component
{
    public $staffList;
    public $categories;

    public function mount()
    {
        $barId = auth()->user()->bar->id;

        $this->staffList = Staff::where('bar_id', $barId)->get();

        // Group products by category name
        $products = Product::where('bar_id', $barId)
            ->where('status', 'available')
            ->orderBy('category')
            ->get()
            ->groupBy('category');

        $this->categories = $products->map(function ($items, $categoryName) {
            return [
                'name' => $categoryName,
                'products' => $items->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'price' => (float) $p->price,
                    ];
                })->values(),
            ];
        })->values();
    }

    public function saveOrder($staffId, $products, $amountRemitted = 0)
    {
        $barId = auth()->user()->bar->id;
        $totalAmount = collect($products)->sum(fn($p) => (float)$p['subtotal']);

        $order = Order::create([
            'bar_id' => $barId,
            'staff_id' => $staffId,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'type' => 'online',
            'total_amount' => $totalAmount,
            'amount_remitted' => (float)$amountRemitted,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        foreach ($products as $productId => $p) {
            if (($p['qty'] ?? 0) > 0) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => (float)$p['qty'],
                    'price' => (float)$p['price'],
                    'subtotal' => (float)$p['subtotal'],
                ]);
            }
        }
        
        return redirect()->route('dashboard.stock-keeper')->with('success', 'Order saved successfully.');

        $this->reset(['name', 'category', 'price', 'cost_price', 'quantity', 'status', 'image']);
    }

    public function render()
    {
        return view('livewire.owner.stock-keeper')
            ->layout('components.layouts.ownerapp', ['title' => 'Stock Keeper / Bar Register']);
    }
}
