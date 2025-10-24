<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\Staff;
use App\Models\Product;
use App\Models\OrderItem;
use App\Helper\GeneratesOrderNumber;

class StockRecord extends Component
{
    use WithPagination;
    use GeneratesOrderNumber;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $from = '';
    public $to = '';
    public $staffs = [];
    public $categories = [];

    public function mount()
    {
        $barId = auth()->user()->bar->id;

        $this->staffs = Staff::where('bar_id', $barId)->get();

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

    public function addNewSales($data)
    {
        $barId = auth()->user()->bar->id;

        if (empty($data['items'])) {
            return $this->dispatch('error', 'Please add at least one item before saving.');
        }

        if (empty($data['staff_id'])) {
            return $this->dispatch('error', 'Please select a staff before submitting data.');
        }

        if (empty($data['payment_method'])) {
            return $this->dispatch('error', 'Please select the payment method before submitting data.');
        }

        $totalAmount = collect($data['items'])->sum(fn($item) => $item['price'] * $item['quantity']);

        
        $orderNumber = $this->generateUniqueOrderNumber('ORD-', Order::class);

        $order = Order::create([
            'bar_id' => $barId,
            'staff_id' => $data['staff_id'],
            'order_number' => $orderNumber,
            'type' => 'manual',
            'total_amount' => $totalAmount,
            'amount_remitted' => (float)($data['amount_remitted'] ?? 0),
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => $data['payment_method'] ?? 'cash',
        ]);

        foreach ($data['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        $this->dispatch('success', 'New sale recorded successfully.');
    }

    public function render()
    {
        $barId = auth()->user()->bar->id;

        $orders = Order::with(['staff', 'items.product'])
            ->where('bar_id', $barId)
            ->orderByDesc('created_at')
            ->paginate(20);

        $totalSales = Order::where('bar_id', $barId)->sum('total_amount');
        $totalRemitted = Order::where('bar_id', $barId)->sum('amount_remitted');
        $totalProfit = Order::where('bar_id', $barId)->sum('profit');
        $totalLoss = Order::where('bar_id', $barId)->sum('loss');
        $balance = $totalSales - $totalRemitted;

        return view('livewire.owner.stock-record', [
            'orders' => $orders,
            'staticSummary' => [
                'sales' => $totalSales,
                'remitted' => $totalRemitted,
                'profit' => $totalProfit,
                'loss' => $totalLoss,
                'balance' => $balance,
            ],
        ])->layout('components.layouts.ownerapp', ['title' => 'All Stock Records / Bar Register']);
    }
}

