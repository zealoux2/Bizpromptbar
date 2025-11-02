<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Staff;
use App\Models\Product;
use App\Models\OrderItem;

class Dashboard extends Component
{
    public $user;
    public $bar;
    public $products;
    public $totalProducts;
    public $totalProductInStock;
    public $totalProductOutOfStock;

    // For filtering
    public $fromDate;
    public $toDate;

    
    public $staffs = [];
    public $categories = [];

    public function mount()
    {
        $this->user = Auth::user();
        $this->bar = $this->user->bar;

        if ($this->bar) {
            $this->products = $this->bar->products;

            // Product stats
            $this->totalProducts = $this->products->count();
            $this->totalProductInStock = $this->products->where('quantity', '>', 0)->sum('quantity');
            $this->totalProductOutOfStock = $this->products->where('quantity', '<=', 0)->count();
        } else {
            $this->products = collect();
            $this->totalProducts = 0;
            $this->totalProductInStock = 0;
            $this->totalProductOutOfStock = 0;
        }

    }

    public function getFilteredStatsProperty()
    {
        if (!$this->bar) {
            return [
                'sales' => 0,
                'profit' => 0,
                'loss' => 0,
            ];
        }

        // Start from the bar's stored totals
        $sales = $this->bar->total_sales;
        $profit = $this->bar->total_profit;
        $loss = $this->bar->total_loss;

        // If you later decide to calculate filtered values from orders table, this method can be extended.
        // For now, we show stored totals regardless of date selection.
        return compact('sales', 'profit', 'loss');
    }

    public function render()
    {
        $barId = auth()->user()->bar->id;

        // Build the base query
        $orders = Order::with(['staff', 'items.product'])
            ->where('bar_id', $barId)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        
        return view('livewire.owner.dashboard', [
            'orders' => $orders,
            'totalProducts' => $this->totalProducts,
            'totalProductInStock' => $this->totalProductInStock,
            'totalProductOutOfStock' => $this->totalProductOutOfStock,
            'filteredStats' => $this->filteredStats,
        ])->layout('components.layouts.ownerapp');
    }
}
