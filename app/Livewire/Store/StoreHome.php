<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\StoreVisit;
use App\Models\Product;
use App\Models\VisitCartItem;
use App\Models\Staff;
use App\Models\TableQrCode;
use App\Models\Customer;

class StoreHome extends Component
{
    public $storeVisit;
    public $bar;
    
    public $staff = null;
    public $table = null;

    public $products;
    public $popularProducts;
    public $categories;

    public $activeCategory = 'Popular Drinks';
    public $linkExpired = false;
    public $token;
    public $currency;
    public $customer;


    public function mount($token)
    {
        $this->token = $token;

        $this->storeVisit = StoreVisit::where('visit_token', $token)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        if (!$this->storeVisit) {
            $this->linkExpired = true;
            return;
        }

        $this->bar = $this->storeVisit->bar;

        $this->phonenumberValidate();

        $this->storeVisit->update([
            'expires_at' => now()->addHours(4),
        ]);

        $this->staff = Staff::find($this->storeVisit->staff_id);
        $this->table = TableQrCode::find($this->storeVisit->table_id);

        // Load products
        $this->loadProducts();
        
        $this->currency = $this->bar->currency ?? '₦';
    }

    protected function phonenumberValidate()
    {
        $tokenCookie = request()->cookie('customer_token');

        if ($tokenCookie) {
            $this->customer = Customer::where('customer_token', $tokenCookie)
                ->where('bar_id', $this->storeVisit->bar_id)
                ->first();

            if ($this->customer) {
                $this->storeVisit->update(['customer_id' => $this->customer->id]);
            }
        }
    }

    protected function loadProducts()
    {
        $this->products = Product::where('bar_id', $this->bar->id)
            ->where('status', 'available')
            ->get();

        $this->popularProducts = $this->products->where('popularity', 'high');
        $this->categories = $this->products->pluck('category')->unique()->values();
    }

    // =========================
    // CART LOGIC
    // =========================

    public function addToCart($productId, $quantity = 1)
    {
        if (!$this->storeVisit || 
            $this->storeVisit->status !== 'active' || 
            $this->storeVisit->expires_at < now()) {

            $this->linkExpired = true;
            return;
        }

        $product = Product::where('id', $productId)
            ->where('bar_id', $this->storeVisit->bar_id)
            ->firstOrFail();

        $cartItem = VisitCartItem::firstOrNew([
            'store_visit_id' => $this->storeVisit->id,
            'product_id' => $product->id,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + $quantity;
        $cartItem->price_snapshot = $product->price;
        $cartItem->save();

        $this->storeVisit->update([
            'expires_at' => $this->storeVisit->expires_at->addMinutes(5)
        ]);

        $this->dispatch('cartUpdated');
    }



    public function removeFromCart($productId)
    {
        if (!$this->storeVisit) return;

        VisitCartItem::where('store_visit_id', $this->storeVisit->id)
            ->where('product_id', $productId)
            ->delete();

        $this->dispatch('cartUpdated');
    }

    public function clearCart()
    {
        if (!$this->storeVisit) return;

        VisitCartItem::where('store_visit_id', $this->storeVisit->id)->delete();
        $this->dispatch('cartUpdated');
    }

    public function getCartItemsProperty()
    {
        if (!$this->storeVisit) return collect();

        return VisitCartItem::with('product')
            ->where('store_visit_id', $this->storeVisit->id)
            ->get();
    }

    public function getCartTotalProperty()
    {
        return $this->cartItems->sum(fn($item) => $item->quantity * $item->price_snapshot);
    }

    public function redirectToCheckout()
    {
        if (!$this->storeVisit) return;

        return redirect()->route('store.checkout', [
            'barSubdomain' => $this->bar->slug,
            'token' => $this->storeVisit->visit_token,
        ]);
    }

    public function render()
    {
        return view('livewire.store.store-home', [
            'cartItems' => $this->cartItems ?? collect(),
            'cartTotal' => $this->cartTotal ?? 0,
            'linkExpired' => $this->linkExpired,
            'currency' => $this->currency,
        ])->layout('components.layouts.storeapp');
    }
}
