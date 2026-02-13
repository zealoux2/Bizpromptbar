<div>

    <div x-data="checkout()" class="px-3 md:px-6 py-12 bg-gray-50">

        <!-- Header -->
        <div class="max-w-7xl mx-auto mb-12">
            <div class="flex items-center gap-3">
                <div class="h-10 w-1 bg-[var(--mainColor)] rounded-full"></div>
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight bg-gradient-to-r from-[var(--mainColor)]  to-[var(--secColor)] bg-clip-text text-transparent">
                        Secure Checkout
                    </h1>
                    <p class="text-slate-400 mt-2 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-[var(--mainColor)]"></i>
                        Complete your order and enjoy your drinks 🍸
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-8 items-start">

            <!-- LEFT: CUSTOMER + PAYMENT -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Customer Info -->
                <div class="bg-white md:shadow rounded-lg md:p-8 py-4 px-3">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="h-8 w-8 rounded-full bg-[var(--mainColor)]/20 flex items-center justify-center">
                            <i class="fas fa-user text-[var(--mainColor)] text-sm"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900">Customer Details <span class="text-sm text-slate-500">(optional)</span></h2>
                    </div>

                    <div class="space-y-5">
                        
                        <div class="relative group">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-sm group-focus-within:text-[var(--mainColor)] transition-colors"></i>
                            <input type="tel" placeholder="Phone Number"
                                class="w-full border border-gray-500 rounded-lg pl-11 pr-4 py-4 focus:outline-none focus:border-[var(--mainColor)]/50 focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all">
                        </div>
                        
                        
                        <textarea name="special_note" id="special_note" rows="4" placeholder="Special Note (Optional)" class="w-full border border-gray-500 rounded-lg p-4 focus:outline-none focus:border-[var(--mainColor)]/50 focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all"></textarea>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white md:shadow rounded-lg md:p-8 py-4 px-3">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="h-8 w-8 rounded-full bg-[var(--mainColor)]/20 flex items-center justify-center">
                            <i class="fas fa-credit-card text-[var(--mainColor)] text-sm"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Payment Method</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <label class="relative group cursor-pointer"
                            :class="payment === 'card' ? 'ring-2 ring-[var(--mainColor)] rounded-lg' : ''">
                            <input type="radio" value="card" x-model="payment" class="absolute opacity-0">
                            <div class="bg-white/[0.03] border border-[var(--mainColor)]/[0.4] rounded-lg p-5 group-hover:border-[var(--mainColor)]/30 transition-all"
                                :class="payment === 'card' ? 'bg-[var(--mainColor)]/5 border-[var(--mainColor)]' : ''">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-[var(--mainColor)]/20 to-[var(--mainColor)]/40 flex items-center justify-center">
                                            <i class="fas fa-credit-card text-[var(--secColor)]"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-600">Credit / Debit Card</p>
                                            <p class="text-sm text-slate-500">Visa, MasterCard</p>
                                        </div>
                                    </div>
                                    <div class="h-5 w-5 rounded-full border-2 transition-all"
                                        :class="payment === 'card' ? 'border-[var(--secColor)] bg-[var(--secColor)]' : 'border-[var(--secColor)] bg-[var(--bgColor)]'">
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="relative group cursor-pointer" :class="payment === 'cash' ? 'ring-2 ring-[var(--mainColor)] rounded-lg' : ''">

                            <input type="radio" value="cash" x-model="payment" class="absolute opacity-0">

                            <div class="bg-white/[0.03] border border-[var(--mainColor)]/[0.4] rounded-lg p-5 group-hover:border-[var(--mainColor)]/30 transition-all" :class="payment === 'cash' ? 'bg-[var(--mainColor)]/5 border-[var(--mainColor)]' : ''">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-[var(--mainColor)]/20 to-[var(--mainColor)]/40 flex items-center justify-center">
                                            <i class="fas fa-money-bill-wave text-[var(--secColor)]"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-600">Cash/Pos on Delivery</p>
                                            <p class="text-sm text-slate-500">Pay when you receive your order</p>
                                        </div>
                                    </div>
                                    <div class="h-5 w-5 rounded-full border-2 transition-all"
                                        :class="payment === 'cash' ? 'border-[var(--secColor)] bg-[var(--secColor)]' : 'border-[var(--secColor)] bg-[var(--bgColor)]'">
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            @php
                $subtotals = collect($cart)->sum(function ($item) {
                    $product = \App\Models\Product::find($item['product_id']);
                    return $product->price * $item['qty'];
                });
                $serviceFee = 1000;
                $total = $subtotals + $serviceFee;
            @endphp

            <!-- RIGHT: ORDER SUMMARY -->
            <div class="lg:col-span-1">
                <div class="bg-white md:shadow rounded-lg md:p-6 py-4 px-3 sticky top-10">

                    <div class="flex items-center gap-3 mb-8">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-[var(--mainColor)]/20 to-[var(--mainColor)]/40 flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-[var(--secColor)] text-sm"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-600">Order Summary</h2>
                    </div>

                    <!-- Item -->
                    @foreach($cart as $item)
                        @php
                            $product = \App\Models\Product::find($item['product_id']);
                            $subtotal = $product->price * $item['qty'];
                        @endphp

                        <div class=" mb-4">
                            <div class="flex justify-between">
                                <div>
                                    <p class="font-semibold text-sm">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{$this->currency}}{{ number_format($product->price) }} × {{ $item['qty'] }}
                                    </p>
                                </div>
                                <div>
                                    <p class="font-medium text-[var(--secColor)] text-sm">
                                        {{$this->currency}}{{ number_format($subtotal) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    <div class="border-t border-white/[0.08] pt-6 space-y-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="text-green-500 font-bold">{{$this->currency}}{{ number_format($subtotals) }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">
                                Taxes <i class="fas fa-info-circle text-xs text-gray-400" title="Includes applicable taxes and a fixed service fee"></i>
                            </span>
                            <span class="text-green-500 font-medium">{{$this->currency}}1,000</span>
                        </div>

                        <!-- Promo -->
                        <div x-data="{ showPromo: false }" class="mt-5">
                            <p @click="showPromo = !showPromo" class="text-emerald-800 mb-3 flex items-center cursor-pointer">
                                <i class="fas fa-info-circle mr-2"></i>
                                Have a promo code? Enter it below.
                            </p>

                            <div x-show="showPromo" x-transition class="flex mb-8">
                                <div class="relative flex-1">
                                    <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-600 text-sm"></i>
                                    <input type="text" placeholder="Promo code"
                                        class="w-full bg-white/[0.02] border border-gray-300 rounded-l-lg pl-11 pr-4 py-3 text-gray-700">
                                </div>
                                <button class="bg-[var(--mainColor)] text-slate-50 font-semibold px-6 rounded-r-lg transition-all flex items-center gap-2">
                                    <span>Apply</span>
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </button>
                            </div>

                        </div>

                        <div class="flex justify-between items-center text-lg mt-6 pt-4 border-t border-gray-200">
                            <span class="font-semibold text-gray-700">Total</span>
                            <span class="text-2xl font-bold bg-gradient-to-r from-amber-400 to-amber-500 bg-clip-text text-transparent">{{$this->currency}}{{ number_format($total) }}</span>
                        </div>
                    </div>
                    


                    <!-- Checkout Button -->
                    <button 
                        wire:click="confirmOrder"
                        wire:loading.attr="disabled"
                        wire:target="confirmOrder"
                        class="w-full mt-8 btn-secondary flex items-center justify-center gap-2"
                    >

                        <span wire:loading.remove wire:target="confirmOrder">
                            Place Your Order
                        </span>

                        <span wire:loading wire:target="confirmOrder" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4l3-3-3-3v4a12 12 0 00-12 12h4z">
                                </path>
                            </svg>
                            Processing...
                        </span>

                    </button>


                    <p class="text-xs text-center text-slate-600 mt-6 flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt"></i>
                        Secure transaction • 256-bit encryption
                    </p>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('orderCompleted', (data) => {
                localStorage.removeItem('store_cart');
                window.location.href = data.redirect;
            });

            window.addEventListener('cartCleared', () => {
                localStorage.removeItem('store_cart');
            });

        });
    </script>


</div>