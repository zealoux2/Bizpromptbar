<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\StoreVisit;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Models\Staff;
use App\Models\TableQrCode;
use App\Models\Bar;


class Checkout extends Component
{
    public $storeVisit;
    public $bar;

    public $payment = 'card';
    public $currency;
    public $token;

    public $staff = null;
    public $table = null;

    public $bonusBalance = 0;
    public $useBonus = false;
    public $special_note = '';

    public function mount($token)
    {
        $this->storeVisit = StoreVisit::with('cartItems.product')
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

        $this->staff = Staff::find($this->storeVisit->staff_id);
        $this->table = TableQrCode::find($this->storeVisit->table_id);

        if ($this->storeVisit && $this->storeVisit->customer) {
            $this->bonusBalance = $this->storeVisit->customer->bonus_balance;
        }


        $this->currency = $this->bar->currency ?? '₦';
    }

    public function confirmOrder()
    {
        if ($this->storeVisit->cartItems->isEmpty()) {
            return redirect()->route('store.visit', [
                'barSubdomain' => $this->bar->slug,
                'token' => $this->storeVisit->visit_token
            ]);
        }

        $this->validate([
            'special_note' => 'nullable|string|max:250',
        ]);

        DB::transaction(function () {

            $cartItems = $this->storeVisit
                ->cartItems()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                return;
            }

            $grandTotal = 0;

            $order = Order::create([
                'bar_id' => $this->bar->id,
                'staff_id' => $this->storeVisit->staff_id,
                'table_id' => $this->storeVisit->table_id,
                'store_visit_id' => $this->storeVisit->id,
                'type' => 'online',
                'total_amount' => 0,
                'status' => 'pending',
                'customer_request' => $this->special_note,
                'payment_status' => 'unpaid',
                'payment_method' => $this->payment,
            ]);

            foreach ($cartItems as $item) {
                $subtotal = $item->quantity * $item->price_snapshot;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price_snapshot,
                    'subtotal' => $subtotal,
                ]);

                $grandTotal += $subtotal;
            }

            $serviceFee = $this->bar->service_fee ?? 0;
            $taxFee = $this->bar->tax_fee ?? 0;

            $serviceAmount = ceil($grandTotal * $serviceFee) / 100;
            $taxAmount = ceil($grandTotal * $taxFee) / 100;

            $grandTotal += $serviceAmount + $taxAmount;

            $bonusApplied = 0;
            if ($this->useBonus && $this->storeVisit->customer) {
                $bonusApplied = min($this->storeVisit->customer->bonus_balance, $grandTotal);
                $grandTotal -= $bonusApplied;

                $this->storeVisit->customer->decrement('bonus_balance', $bonusApplied);
            }

            $order->update([
                'total_amount' => $grandTotal,
                'bonus_used' => $bonusApplied,
                'service_fee_amount' => $serviceAmount,
                'tax_amount' => $taxAmount,
            ]);

            // Clear cart
            $this->storeVisit->cartItems()->delete();
        });

        return redirect()->route('store.your-order', [
            'barSubdomain' => $this->bar->slug,
            'token' => $this->storeVisit->visit_token
        ])->with('success', 'Order confirmed successfully!');
    }



    public function render()
    {
        $cartItems = $this->storeVisit
            ->cartItems()
            ->with('product')
            ->get();

        $cartTotal = $cartItems
            ->sum(fn($item) => $item->quantity * $item->price_snapshot);

        $tax_fee = $this->bar->tax_fee ?? 0;
        $service_charge = $this->bar->service_fee ?? 0;

        return view('livewire.store.checkout', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'currency' => $this->currency,
            'tax_fee' => $tax_fee,
            'service_charge' => $service_charge,
            'bonusBalance' => $this->bonusBalance,
        ])->layout('components.layouts.storeapp', ['title' => 'Checkout']);
    }

}
