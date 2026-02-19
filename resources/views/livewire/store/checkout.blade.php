<div x-data="checkout($wire)" class="min-h-screen bg-gray-50">
    <!-- Header -->
    @include('livewire.store.header')

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">
        
        <div class="mb-8 lg:mb-12 relative">
            <div class="absolute inset-0 overflow-hidden rounded-3xl">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-[var(--mainColor)]/5 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-[var(--secColor)]/5 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative bg-white/80 backdrop-blur-sm rounded-xl lg:rounded-xl py-6 px-3 lg:p-10 shadow">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-2 bg-gradient-to-b from-[var(--mainColor)] to-[var(--secColor)] rounded-full"></div>
                        <div>
                            <h1 class="text-3xl lg:text-5xl font-bold">
                                <span class="bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] bg-clip-text text-transparent">
                                    Confirm Order
                                </span>
                            </h1>
                            <div class="flex items-center gap-3 mt-2">
                                <div class="flex items-center gap-2 text-slate-500">
                                    <i class="fas fa-shield-alt text-[var(--mainColor)]"></i>
                                    <span class="text-sm lg:text-base">Complete your order and enjoy your drinks</span>
                                </div>
                                <span class="hidden lg:inline-block w-1 h-1 bg-slate-300 rounded-full"></span>
                                <span class="hidden lg:inline-block text-sm text-slate-400">🍸 Cheers!</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Progress Indicator -->
                    <div class="flex items-center gap-3 lg:gap-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-[var(--mainColor)]/10 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-[var(--mainColor)] text-xs"></i>
                            </div>
                            <span class="text-xs lg:text-sm font-medium text-gray-600">Checkout</span>
                        </div>
                        <div class="w-6 h-0.5 bg-[var(--mainColor)]/30"></div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-[var(--mainColor)] flex items-center justify-center">
                                <i class="fas fa-lock text-white text-xs"></i>
                            </div>
                            <span class="text-xs lg:text-sm font-medium text-[var(--mainColor)]">Confirm</span>
                        </div>
                        <div class="w-6 h-0.5 bg-gray-200"></div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-check text-gray-400 text-xs"></i>
                            </div>
                            <span class="text-xs lg:text-sm font-medium text-gray-400">Summary</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Grid - Modern Layout -->
        <div class="grid lg:grid-cols-3 gap-6 lg:gap-8 items-start">
            
            <!-- LEFT COLUMN: Customer & Payment -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Customer Info Section -->
                <div class="group relative bg-white rounded-xl lg:rounded-xl hover:shadow transition-all duration-300  overflow-hidden">
                    
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--mainColor)]/5 to-transparent rounded-bl-full"></div>
                    
                    <div class="py-5 px-3 lg:p-8">
                        <div class="flex items-center gap-3 mb-6 lg:mb-8">
                            <div class="relative">
                                <div class="h-8 w-8 rounded-2xl bg-gradient-to-br from-[var(--mainColor)]/20 to-[var(--secColor)]/20 flex items-center justify-center">
                                    <i class="fas fa-comment-dots text-lg text-[var(--mainColor)]"></i>
                                </div>
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                            </div>
                            <div>
                                <h2 class="text-xl lg:text-2xl font-semibold text-gray-800">Customer Request</h2>
                                <p class="text-sm text-gray-500 mt-1">Do you have any special requests or preferences before checkout?</p>
                            </div>
                            <span class="ml-auto text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Optional</span>
                        </div>

                        <div class="space-y-5">
                            <!-- Special Note Textarea -->
                            <div class="relative group/textarea">
                                <div class="absolute top-4 left-4">
                                    <i class="fas fa-pen text-gray-400 group-focus-within/textarea:text-[var(--mainColor)] transition-colors"></i>
                                </div>
                                <textarea name="special_note" 
                                          rows="4" 
                                          placeholder="Special instructions, delivery notes, or preferences..." 
                                          wire:model="special_note"
                                          class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-[var(--mainColor)] focus:bg-white focus:ring-2 focus:ring-[var(--mainColor)]/20 outline-none transition-all duration-300 text-gray-700 placeholder-gray-400 resize-none"></textarea>
                            </div>
                            
                            <!-- Helper Text -->
                            <p class="text-xs text-gray-400 flex items-center gap-2 mt-2">
                                <i class="fas fa-info-circle"></i>
                                Add any specific requests or delivery instructions
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Section 
                <div class="relative bg-white rounded-2xl lg:rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--mainColor)]/5 to-transparent rounded-bl-full"></div>
                    
                    <div class="p-5 lg:p-8">
                        <div class="flex items-center gap-3 mb-6 lg:mb-8">
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-[var(--mainColor)]/20 to-[var(--secColor)]/20 flex items-center justify-center">
                                <i class="fas fa-credit-card text-xl text-[var(--mainColor)]"></i>
                            </div>
                            <div>
                                <h2 class="text-xl lg:text-2xl font-semibold text-gray-800">Payment Method</h2>
                                <p class="text-sm text-gray-500 mt-1">Choose how you'd like to pay</p>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <template x-for="method in ['card','cash']" :key="method">
                                <label class="relative group cursor-pointer" 
                                       :class="payment === method ? 'ring-2 ring-[var(--mainColor)] ring-offset-2 rounded-2xl' : ''">
                                    <input type="radio" 
                                           :value="method" 
                                           wire:model="payment" 
                                           class="absolute opacity-0">
                                    
                                    <div class="relative overflow-hidden rounded-2xl transition-all duration-300"
                                         :class="payment === method ? 'bg-gradient-to-br from-[var(--mainColor)]/10 to-[var(--secColor)]/10 border-[var(--mainColor)]' : 'bg-gray-50 border-2 border-gray-200 hover:border-[var(--mainColor)]/30'">
                                        
                                        <div class="absolute inset-0 opacity-5">
                                            <div class="absolute -right-4 -top-4 w-20 h-20 bg-[var(--mainColor)] rounded-full"></div>
                                            <div class="absolute -left-4 -bottom-4 w-16 h-16 bg-[var(--secColor)] rounded-full"></div>
                                        </div>
                                        
                                        <div class="relative p-5">
                                            <div class="flex items-start justify-between">
                                                <div class="flex items-center gap-4">
                                                    
                                                    <div class="h-14 w-14 rounded-xl bg-white shadow-sm flex items-center justify-center">
                                                        <i :class="method === 'card' ? 'fas fa-credit-card text-2xl text-[var(--mainColor)]' : 'fas fa-money-bill-wave text-2xl text-[var(--mainColor)]'"></i>
                                                    </div>
                                                    
                                                    <div>
                                                        <p class="font-semibold text-gray-800 text-lg" 
                                                           x-text="method === 'card' ? 'Card Payment' : 'Cash on Delivery'">
                                                        </p>
                                                        <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                                                            <i :class="method === 'card' ? 'fab fa-cc-visa' : 'fas fa-truck'" 
                                                               class="text-xs"></i>
                                                            <span x-text="method === 'card' ? 'Pay online securely' : 'Pay when you receive'"></span>
                                                        </p>
                                                    </div>
                                                </div>
                                                
                                                
                                                <div class="relative">
                                                    <div class="h-6 w-6 rounded-full border-2 transition-all duration-200"
                                                         :class="payment === method ? 'border-[var(--mainColor)] bg-[var(--mainColor)]' : 'border-gray-300 bg-white'">
                                                        <div class="absolute inset-0 flex items-center justify-center" x-show="payment === method">
                                                            <i class="fas fa-check text-white text-xs"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="mt-4 pt-4 border-t border-gray-200/50" x-show="payment === method">
                                                <p class="text-xs text-gray-500 flex items-center gap-2">
                                                    <i class="fas fa-lock text-[var(--mainColor)]"></i>
                                                    <span x-text="method === 'card' ? 'Your payment info is encrypted and secure' : 'No extra charges for cash payment'"></span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>
                        
                        <div class="mt-6 flex items-center gap-3 text-xs text-gray-400 bg-gray-50 p-3 rounded-xl">
                            <i class="fas fa-shield-alt text-[var(--mainColor)]"></i>
                            <span>All transactions are secure and encrypted. We never store your payment details.</span>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- RIGHT COLUMN: Order Summary - Sticky on Desktop -->
            <div class="lg:col-span-1">
                <div class="sticky top-6 space-y-6 ">
                    <div class="bg-white rounded-lg md:rounded-lg shadow overflow-hidden border-t-4 border-[var(--mainColor)]">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--mainColor)]/5 to-transparent rounded-bl-full"></div>

                        <div class="px-4 py-5 lg:p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between text-gray-600">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-shopping-bag text-2xl"></i>
                                    <h3 class="font-semibold text-lg">Order Summary</h3>
                                </div>
                                <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-sm" x-text="cart.length + ' items'"></span>
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <div class="p-5 lg:p-6">
                            <div class="space-y-4 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                                <template x-for="(item, index) in cart" :key="item.product_id">
                                    <div class="flex items-start gap-4 group hover:bg-gray-50 p-2 rounded-xl transition-all duration-200"
                                         x-show="item.qty > 0">
                                        <!-- Item Icon -->
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[var(--mainColor)]/10 to-[var(--secColor)]/10 flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-wine-bottle text-[var(--mainColor)]"></i>
                                        </div>
                                        
                                        <!-- Item Details -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between items-start">
                                                <p class="font-semibold text-gray-800 text-sm truncate" x-text="item.name"></p>
                                                <button @click="removeItem(index)" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <i class="fas fa-times text-gray-400 hover:text-red-500 text-xs"></i>
                                                </button>
                                            </div>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-xs text-gray-500" x-text="`${currency}${item.price} × ${item.qty}`"></span>
                                                <span class="font-semibold text-[var(--mainColor)] text-sm" x-text="`${currency}${item.total.toLocaleString()}`"></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- Empty Cart State -->
                                <div x-show="cart.length === 0" class="text-center py-8">
                                    <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-shopping-bag text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500">Your cart is empty</p>
                                    <a href="/menu" class="text-[var(--mainColor)] text-sm mt-2 inline-block">Browse drinks →</a>
                                </div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="mt-6 space-y-3">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">Subtotal</span>
                                    <span class="font-medium text-gray-800" x-text="`${currency}${subtotal().toLocaleString()}`"></span>
                                </div>
                                
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500 flex items-center gap-1">
                                        Tax Fee
                                        <i class="fas fa-info-circle text-gray-400 text-xs" title="Fixed service fee"></i>
                                    </span>
                                    <span class="font-medium text-gray-800" x-text="`${currency}${taxAmount()}`"></span>
                                </div>
                                
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500 flex items-center gap-1">
                                        Service Fee
                                        <i class="fas fa-info-circle text-gray-400 text-xs" title="Fixed service fee"></i>
                                    </span>
                                    <span class="font-medium text-gray-800" x-text="`${currency}${serviceAmount()}`"></span>
                                </div>
                                
                                <!-- Divider -->
                                <div class="border-t border-gray-200 my-4"></div>

                                <!-- Bonus Section -->
                                <div x-show="bonusBalance > 0"
                                    class="flex items-center justify-between text-sm bg-green-50 p-3 rounded-lg">

                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox"
                                            x-model="$wire.useBonus"
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">

                                        <span class="text-gray-700">
                                            Use Bonus ({{$currency}}<span x-text="bonusBalance.toLocaleString()"></span>)
                                        </span>
                                    </label>

                                    <span x-show="$wire.useBonus" class="text-green-600 font-semibold">
                                        -<span x-text="`${currency}${appliedBonus().toLocaleString()}`"></span>
                                    </span>
                                </div>
                                
                                <!-- Total -->
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 font-semibold">Total</span>
                                    <div class="text-right">
                                        <span class="text-2xl font-bold bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] bg-clip-text text-transparent" 
                                              x-text="`${currency}${grandTotal().toLocaleString()}`">
                                        </span>
                                        <p class="text-xs text-gray-400">Including all taxes</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Checkout Button -->
                            <button @click="placeOrder()" 
                                    :disabled="loading || cart.length === 0" 
                                    class="btn-secondary w-full mt-6 relative group overflow-hidden rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">
                                
                                <!-- Button Content -->
                                <div class="relative flex items-center justify-center gap-3">
                                    <span x-show="!loading">
                                        <i class="fas fa-lock mr-2"></i>
                                        Place Your Order
                                    </span>
                                    <span x-show="loading" class="flex items-center gap-3">
                                        <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a12 12 0 00-12 12h4z"></path>
                                        </svg>
                                        Processing...
                                    </span>
                                </div>
                                
                            </button>

                            <!-- Trust Badges -->
                            <div class="mt-4 flex items-center justify-center gap-4 text-xs text-gray-400">
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-lock text-[var(--mainColor)]"></i>
                                    <span>Secure</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-shield-alt text-[var(--mainColor)]"></i>
                                    <span>Protected</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-clock text-[var(--mainColor)]"></i>
                                    <span>30 min delivery</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Support Card -->
                    <div class="bg-gray-50 rounded-xl p-4 hidden lg:block">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[var(--mainColor)]/10 flex items-center justify-center">
                                <i class="fas fa-headset text-[var(--mainColor)]"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Need help?</p>
                                <p class="text-xs text-gray-500">Contact our support team</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--mainColor);
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: var(--secColor);
        }
        
        /* Mobile Optimizations */
        @media (max-width: 640px) {
            .sticky {
                position: relative;
                top: 0;
            }
            
            .bg-white {
                border-radius: 1rem !important;
            }
        }
        
        /* Loading Animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .loading-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>

    <script>
        function checkout($wire) {
            return {
                cart: @js($cartItems->map(fn($i) => [
                    'product_id' => $i->product->id,
                    'name' => $i->product->name,
                    'price' => $i->price_snapshot,
                    'qty' => $i->quantity,
                    'total' => $i->quantity * $i->price_snapshot
                ])),
                currency: @js($currency ?? '₦'),
                tax_fee: @js($tax_fee ?? 0),
                service_charge: @js($service_charge ?? 0),
                payment: 'card',
                special_note: '',
                loading: false,
                bonusBalance: @js($bonusBalance ?? 0),

                subtotal() {
                    return this.cart.reduce((sum, item) => sum + item.total, 0);
                },

                taxAmount() {
                    return (this.subtotal() * this.tax_fee) / 100;
                },

                serviceAmount() {
                    return (this.subtotal() * this.service_charge) / 100;
                },

                totals() {
                    return this.subtotal() + this.taxAmount() + this.serviceAmount();
                },

                appliedBonus() {
                    if (!this.$wire.useBonus) return 0;

                    return Math.min(this.bonusBalance, this.totals());
                },

                grandTotal() {
                    return this.totals() - this.appliedBonus();
                },


                removeItem(index) {
                    this.cart.splice(index, 1);
                    // Optional: Sync with backend
                    // $wire.updateCart(this.cart);
                },

                placeOrder() {
                    if (!this.cart.length) {
                        alert('Your cart is empty');
                        return;
                    }
                    
                    this.loading = true;

                    // Call Livewire method
                    $wire.confirmOrder().then(() => {
                        this.loading = false;
                    }).catch((error) => {
                        this.loading = false;
                        console.error('Order failed:', error);
                    });
                }
            }
        }
    </script>
</div>