<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\Staff;
use App\Models\Product;
use App\Models\OrderItem;
use App\Helper\GeneratesOrderNumber;
use Illuminate\Support\Facades\DB;

class StockRecord extends Component
{
    use WithPagination;
    use GeneratesOrderNumber;

    protected $paginationTheme = 'tailwind';

    protected $listeners = ['new_sales' => '$refresh', 'refreshComponent' => '$refresh', 'deleteOrder' => 'deleteOrder'];

    public $search = '';
    public $from = '';
    public $to = '';
    public $staffs = [];
    public $categories = [];

    public $filteredSummary = [
        'sales' => 0,
        'remitted' => 0,
        'balance' => 0,
    ];

    public $showEditModal = false;
    public $editingOrder = [];
    public $editingItems = [];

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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFrom()
    {
        $this->resetPage();
    }

    public function updatingTo()
    {
        $this->resetPage();
    }

    public function addNewSales($data)
    {
        $barId = auth()->user()->bar->id;

        if (empty($data['items'])) {
            $this->dispatch('items_error', status: 'error', message: 'Please add at least one item before saving.');
            return;
        }

        if (empty($data['staff_id'])) {
            $this->dispatch('items_error', status: 'error', message: 'Please select a staff before submitting data.');
            return;
        }

        if (empty($data['payment_method'])) {
            $this->dispatch('items_error', status: 'error', message: 'Please select the payment method before submitting data.');
            return;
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

        $this->resetPage();

        $this->dispatch('new_sales', [
            'message' => 'New sale recorded successfully.'
        ]);
    }

    public function editOrder($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        $this->editingOrder = $order->toArray();
        $this->editingItems = $order->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name ?? '',
                'quantity' => (int) $item->quantity,
                'payment_method' => (float) $item->payment_method,
                'price' => (float) $item->price,
                'subtotal' => (float) $item->subtotal,
            ];
        })->toArray();

        $this->showEditModal = true;
    }

    public function updateItemQuantity($index, $quantity)
    {
        // Ensure minimum of 1
        $quantity = max(1, (int) $quantity);
        $this->editingItems[$index]['quantity'] = $quantity;

        // Recalculate subtotal for this item
        $price = (float) $this->editingItems[$index]['price'];
        $this->editingItems[$index]['subtotal'] = $quantity * $price;

        // Update total + remitted
        $this->recalculateTotals();
    }

    public function removeItem($index)
    {
        $itemId = $this->editingItems[$index]['id'] ?? null;

        // Delete from DB first if exists
        if ($itemId) {
            OrderItem::where('id', $itemId)->delete();
        }

        unset($this->editingItems[$index]);
        $this->editingItems = array_values($this->editingItems);

        // Recalculate totals
        $this->recalculateTotals();
    }

    private function recalculateTotals()
    {
        $total = collect($this->editingItems)->sum('subtotal');
        $this->editingOrder['total_amount'] = $total;
        $this->editingOrder['amount_remitted'] = $total; // optional (sync)
    }

    public function updateOrder()
    {
        try {
            DB::transaction(function () {
                $order = Order::findOrFail($this->editingOrder['id']);

                $order->update([
                    'staff_id' => $this->editingOrder['staff_id'],
                    'payment_method' => $this->editingOrder['payment_method'],
                    'amount_remitted' => $this->editingOrder['amount_remitted'],
                    'total_amount' => $this->editingOrder['total_amount'],
                ]);

                // Update order items
                foreach ($this->editingItems as $itemData) {
                    $item = OrderItem::find($itemData['id']);
                    if ($item) {
                        $item->update([
                            'quantity' => $itemData['quantity'],
                            'price' => $itemData['price'],
                            'subtotal' => $itemData['subtotal'],
                        ]);
                    }
                }
            });

            $this->dispatch('order-updated', status: 'success', message: 'Order updated successfully!');
            $this->showEditModal = false;
        } catch (\Exception $e) {
            $this->dispatch('order-updated', status: 'error', message: 'Something went wrong while updating!');
        }
    }


    public function deleteOrder($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $order = Order::with('items')->findOrFail($id);
                
                $order->items()->delete();
                
                $order->delete();
            });

            $this->dispatch('order-deleted', status: 'success', message: 'Order deleted successfully!');
        } catch (\Exception $e) {
            $this->dispatch('order-deleted', status: 'error', message: 'Failed to delete order. Please try again.');
        }
    }

    public function render()
    {
        $barId = auth()->user()->bar->id;

        // Build the base query
        $query = Order::with(['staff', 'items.product'])
            ->where('bar_id', $barId)
            ->orderByDesc('created_at');

        // Apply filters
        if ($this->search) {
            $s = '%' . $this->search . '%';
            $query->where(function($q) use ($s) {
                $q->where('order_number', 'like', $s)
                ->orWhereHas('staff', fn($q2) => $q2->where('name', 'like', $s));
            });
        }

        if ($this->from) {
            $query->whereDate('created_at', '>=', $this->from);
        }

        if ($this->to) {
            $query->whereDate('created_at', '<=', $this->to);
        }

        $orders = $query->paginate(30);

        
        $hasFilter = $this->search || $this->from || $this->to;

        if ($hasFilter) {
            $filteredTotalsQuery = clone $query;
            $sales = (float) $filteredTotalsQuery->sum('total_amount');
            $remitted = (float) $filteredTotalsQuery->sum('amount_remitted');
            $balance = $sales - $remitted;
        } else {
            $sales = (float) $orders->sum('total_amount');
            $remitted = (float) $orders->sum('amount_remitted');
            $balance = $sales - $remitted;
        }

        $this->filteredSummary = [
            'sales' => $sales,
            'remitted' => $remitted,
            'balance' => $balance,
        ];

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
