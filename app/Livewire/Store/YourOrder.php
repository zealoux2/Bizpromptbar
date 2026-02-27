<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\StoreVisit;
use App\Models\Order;
use App\Models\Staff;
use App\Models\TableQrCode;
use App\Models\Bar;
use App\Models\Customer;

class YourOrder extends Component
{
    public $token;
    public $storeVisit;
    public $order;
    public $bar;
    public $staff = null;
    public $table = null;
    public $currency;
    public $linkExpired = false;

    public $phone;
    public $name;
    public $sms_opt_in = false;

    public function mount($token)
    {
        $this->token = $token;

        $this->storeVisit = StoreVisit::with('bar')
            ->where('visit_token', $token)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        $bar = Bar::where('slug', request()->route('barSubdomain'))->first();

        if (!$this->storeVisit) {
            return redirect()->route('store.visit', [
                'barSubdomain' => $bar->slug,
                'token' => $token
            ]);
        }

        $this->bar = $this->storeVisit->bar;

        // Fetch latest order for this visit
        $this->order = Order::with('items')
            ->where('store_visit_id', $this->storeVisit->id)
            ->latest()
            ->first();

        $this->staff = $this->storeVisit->staff_id
            ? Staff::find($this->storeVisit->staff_id)
            : null;

        $this->table = $this->storeVisit->table_id
            ? TableQrCode::find($this->storeVisit->table_id)
            : null;

        $this->currency = $this->bar->currency ?? '₦';
    }

    public function updateCustomerDetails()
    {
        $this->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'required',
            'sms_opt_in' => 'boolean',
        ]);


        if ($this->phone) {

            $customer = Customer::firstOrCreate(
                [
                    'bar_id' => $this->bar->id,
                    'phone' => $this->phone,
                ],
                [
                    'name' => $this->name,
                    'customer_token' => \Illuminate\Support\Str::random(60),
                    'sms_opt_in' => $this->sms_opt_in,
                ]
            );

            $this->storeVisit->update(['customer_id' => $customer->id]);
            $this->order->update(['customer_id' => $customer->id]);

            cookie()->queue(
                cookie('customer_token', $customer->customer_token, 60 * 24 * 365)
            );

            return;
        }


    }

    public function checkStatus()
    {
        if (!$this->order) {
            return;
        }

        if (in_array($this->order->status, ['accepted', 'completed', 'cancelled'])) {
            return;
        }

        $newStatus = Order::where('id', $this->order->id)
            ->value('status');

        if ($newStatus && $newStatus !== $this->order->status) {
            $this->order->status = $newStatus;
            $this->order->updated_at = now();
        }
    }

    public function editOrder()
    {
        return redirect()->route('store.visit', [
            'barSubdomain' => $this->bar->slug,
            'token' => $this->token,
        ]);
    }

    public function cancelOrder()
    {
        if (!$this->order) {
            return;
        }

        \DB::transaction(function () {

            $this->order->update([
                'status' => 'cancelled',
            ]);

            $this->storeVisit->cartItems()->delete();

        });

        return redirect()->route('store.visit', [
            'barSubdomain' => $this->bar->slug,
            'token' => $this->token,
        ]);
    }



    public function render()
    {
        $cartItems = $this->order?->items ?? collect();

        $subtotals = $cartItems->sum('subtotal');

        $serviceFee = $this->order->service_fee_amount ?? 0;

        $taxFee = $this->order->tax_amount ?? 0;

        $bonusUsed = $this->order->bonus_used_amount ?? 0;

        $total = $this->order->total_amount;

        $orderStatus = $this->order->status;

        return view('livewire.store.your-order', compact(
            'cartItems',
            'subtotals',
            'total',
            'serviceFee',
            'taxFee',
            'bonusUsed',
            'orderStatus',
        ))->layout('components.layouts.storeapp', [
            'title' => 'Your Order'
        ]);
    }
}
