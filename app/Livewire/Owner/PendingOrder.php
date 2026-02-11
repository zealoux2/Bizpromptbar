<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\Order;
use App\Models\Staff;

class PendingOrder extends Component
{
    public function render()
    {
        $barId = auth()->user()->bar->id;

        $orders = Order::with(['staff','table', 'items.product'])
            ->where('bar_id', $barId)
            ->whereIn('status', ['pending', 'processing', 'accepted'])
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('livewire.owner.pending-order',['orders' => $orders] )->layout('components.layouts.ownerapp', ['title' => 'All Pending Orders']);
    }
}
