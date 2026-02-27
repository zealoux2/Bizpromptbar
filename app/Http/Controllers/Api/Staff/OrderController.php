<?php

namespace App\Http\Controllers\Api\Staff;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StoreVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OrderController extends BaseController
{
    public function index(Request $request)
    {
        $staff = $request->user();

        if (!$staff) {
            return response()->json(['message' => 'Unauthenticated app.'], 401);
        }

        $orders = Order::with(['items.product', 'storeVisit.customer', 'table', 'staff'])
            ->where('status', '!=', 'completed')
            ->where(function ($q) use ($staff) {
                $q->whereNull('staff_id')
                ->orWhere('staff_id', $staff->id);
            })
            ->get();
 
        return $this->success($orders);
    }

    public function accept(Request $request, $orderId)
    {
        $staffId = Auth::guard('staff')->id();

        DB::transaction(function () use ($orderId, $staffId) {
            $order = Order::where('id', $orderId)->lockForUpdate()->first();
            if (!$order || $order->staff_id !== null) return;

            $order->update([
                'staff_id' => $staffId,
                'status' => 'accepted'
            ]);

            $order->storeVisit?->cartItems()->delete();
        });

        return $this->success([], 'Order accepted');
    }

    public function complete(Request $request, $orderId)
    {
        DB::transaction(function () use ($orderId) {
            $order = Order::with(['items', 'storeVisit.customer'])->lockForUpdate()->find($orderId);
            if (!$order || $order->status === 'completed') return;

            $orderTotal = $order->total_amount;

            $order->update(['status' => 'completed']);

            if ($order->storeVisit && $order->storeVisit->customer) {
                $order->storeVisit->customer->increment('total_spent', $orderTotal);
            }
        });

        return $this->success([], 'Order completed');
    }
}