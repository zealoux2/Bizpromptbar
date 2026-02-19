<?php

namespace App\Livewire\StaffFolder;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;
use App\Models\Staff;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\WithPagination;
use App\Models\StoreVisit;


class StaffDashboard extends Component
{
    public $filter = 'all';
    
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public function acceptOrder($orderId)
    {
        DB::transaction(function () use ($orderId) {

            $order = Order::where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$order || $order->staff_id !== null) {
                return;
            }

            $order->update([
                'staff_id' => Auth::guard('staff')->id(),
                'status' => 'accepted'
            ]);

            
            StoreVisit::where('id', $order->store_visit_id)
                ->first()
                ?->cartItems()
                ->delete();
        });
        
        $this->resetPage();
    }


    public function completeOrder($orderId)
    {
        DB::transaction(function () use ($orderId) {

            $order = Order::with(['items', 'storeVisit.customer'])
                ->lockForUpdate()
                ->find($orderId);

            if (!$order || $order->status === 'completed') {
                return;
            }

            $orderTotal = $order->total_amount;

            $order->update([
                'status' => 'completed'
            ]);

            // Update customer's total_spent
            if ($order->storeVisit && $order->storeVisit->customer) {
                $order->storeVisit->customer->increment('total_spent', $orderTotal);
            }
        });

        $this->resetPage();
    }


    public function render()
    {
        $staff = Auth::guard('staff')->user();

        $todayOrdersCount = Order::whereDate('created_at', Carbon::today())->count();

        $todayRevenue = OrderItem::whereHas('order', function ($q) {
            $q->whereDate('created_at', Carbon::today())->where('status', 'completed');
        })->sum('subtotal');

        $orders = Order::with(['items.product','table'])
            ->where(function ($q) use ($staff) {
                $q->whereNull('staff_id')
                ->orWhere('staff_id', $staff->id)
                ->where('status', '!=', 'completed');
            })
            ->paginate(20);

            $currency = User::where('bar_id', $staff->bar_id)->value('currency');

        return view('livewire.staff-folder.staff-dashboard', [
            'todayOrdersCount' => $todayOrdersCount,
            'todayRevenue' => $todayRevenue,
            'orders' => $orders,
            'currency' => $currency,
        ])->layout('components.layouts.staffapp', ['title' => 'Staff Dashboard']);
    }
}
