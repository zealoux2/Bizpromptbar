<div x-data="{ openRewards: false }" wire:poll.3s="checkStatus" class="min-h-screen bg-gray-50">

    <!-- Header -->
    @include('livewire.store.header')

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-6 py-6 lg:py-10">
        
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
                                    Order Summary
                                </span>
                            </h1>
                            <div class="flex items-center gap-3 mt-2">
                                <div class="flex items-center gap-2 text-slate-500">
                                    <i class="fas fa-shield-alt text-[var(--mainColor)]"></i>
                                    <span class="text-sm lg:text-base">Your order has been confirmed</span>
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
                            <div class="w-8 h-8 rounded-full bg-[var(--mainColor)]/10 flex items-center justify-center">
                                <i class="fas fa-lock text-[var(--mainColor)] text-xs"></i>
                            </div>
                            <span class="text-xs lg:text-sm font-medium text-gray-600">Confirm</span>
                        </div>
                        <div class="w-6 h-0.5 bg-gray-200"></div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-[var(--mainColor)] flex items-center justify-center">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span class="text-xs lg:text-sm font-medium text-[var(--mainColor)]">Summary</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- LEFT / ORDER STATUS -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Status Card -->
                <div class="md:p-8 px-4 py-5 rounded-lg bg-white border-t-4 border-green-600 shadow">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl md:text-3xl font-bold text-slate-800 tracking-tight">Your Order</h2>
                            <p class="mt-2 text-slate-500 flex items-center gap-2">
                                <span class="text-sm md:text-base w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                Tracking in real-time
                            </p>
                        </div>
                        <div class="px-3.5 py-2 bg-gray-100 rounded-full">
                            <span class="text-sm font-semibold text-slate-700">#{{ $order->order_number }}</span>
                        </div>
                    </div>

                    <!-- Status Timeline -->
                    <div class="relative mt-8">
                        <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-gray-300"></div>
                        
                        <ul class="space-y-6 relative"   x-data="{ orderStatus: @entangle('order.status') }">

                            <!-- STEP 1: ORDER RECEIVED -->
                            <li class="flex md:flex-row flex-col md:items-center md:justify-between gap-4">
                                <div class="flex items-center space-x-4">

                                    <span
                                        class="relative flex items-center justify-center w-10 h-10 rounded-full transition-all"
                                        :class="orderStatus === 'pending'
                                            ? 'bg-green-500'
                                            : 'bg-gray-200'"
                                    >
                                        <span
                                            class="w-2 h-2 rounded-full"
                                            :class="orderStatus === 'pending'
                                                ? 'bg-white animate-pulse'
                                                : 'bg-gray-400'"
                                        ></span>
                                    </span>

                                    <div>
                                        <span
                                            class="transition-all"
                                            :class="orderStatus === 'pending'
                                                ? 'text-green-600 font-semibold'
                                                : 'text-gray-500'"
                                        >
                                            Order Received
                                        </span>
                                        <p class="text-sm text-slate-500">
                                            Your order has been placed successfully
                                        </p>
                                    </div>
                                </div>

                                <p
                                    class="text-sm px-4 py-1 rounded-full w-fit ml-14 md:ml-0 transition-all"
                                    :class="orderStatus === 'pending'
                                        ? 'bg-green-600 text-white'
                                        : 'bg-gray-200 text-gray-600'"
                                >
                                    {{ $order->created_at->format('h:i A') }}
                                </p>
                            </li>

                            <!-- STEP 2: ACCEPTED -->
                            <li class="flex md:flex-row flex-col md:items-center md:justify-between gap-4">
                                <div class="flex items-center space-x-4">

                                    <span
                                        class="w-10 h-10 rounded-full flex items-center justify-center transition-all"
                                        :class="orderStatus === 'accepted'
                                            ? 'bg-green-500'
                                            : 'bg-gray-200'"
                                    >
                                        <span
                                            class="w-2 h-2 rounded-full"
                                            :class="orderStatus === 'accepted'
                                                ? 'bg-white'
                                                : 'bg-gray-400'"
                                        ></span>
                                    </span>

                                    <div>
                                        <span
                                            class="font-medium transition-all"
                                            :class="orderStatus === 'accepted'
                                                ? 'text-green-600 font-semibold'
                                                : 'text-slate-600'"
                                        >
                                            Accepted by Staff
                                        </span>
                                        <p class="text-sm text-slate-400">
                                            Your order will be delivered shortly
                                        </p>
                                    </div>
                                </div>

                                <p x-show="orderStatus === 'accepted'"
                                class="text-sm px-4 py-1 rounded-full w-fit ml-14 md:ml-0 transition-all"
                                :class="orderStatus === 'accepted'
                                    ? 'bg-green-600 text-white'
                                    : 'bg-gray-200 text-gray-600'">
                                    <span x-text="orderStatus === 'accepted' ? '{{ $order->updated_at->format('h:i A') }}' : ''"></span>
                                </p>
                            </li>

                            
                            <!-- STEP 2: COMPLETED -->
                            <li class="flex md:flex-row flex-col md:items-center md:justify-between gap-4">
                                <div class="flex items-center space-x-4">

                                    <span
                                        class="w-10 h-10 rounded-full flex items-center justify-center transition-all"
                                        :class="orderStatus === 'completed'
                                            ? 'bg-green-500'
                                            : 'bg-gray-200'"
                                    >
                                        <span
                                            class="w-2 h-2 rounded-full"
                                            :class="orderStatus === 'completed'
                                                ? 'bg-white'
                                                : 'bg-gray-400'"
                                        ></span>
                                    </span>

                                    <div>
                                        <span
                                            class="font-medium transition-all"
                                            :class="orderStatus === 'completed'
                                                ? 'text-green-600 font-semibold'
                                                : 'text-slate-600'"
                                        >
                                            Completed
                                        </span>
                                        <p class="text-sm text-slate-400">
                                            Enjoy your drinks! 🍸
                                        </p>
                                    </div>
                                </div>

                                <p x-show="orderStatus === 'completed'"
                                class="text-sm px-4 py-1 rounded-full w-fit ml-14 md:ml-0 transition-all"
                                :class="orderStatus === 'completed'
                                    ? 'bg-blue-600 text-white'
                                    : 'bg-gray-200 text-gray-600'">
                                    <span x-text="orderStatus === 'completed' ? '{{ $order->updated_at->format('h:i A') }}' : ''"></span>
                                </p>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- Rewards CTA -->
                @if(!$storeVisit->customer)
                    <div class="p-6 rounded-2xl bg-gray-100">
                        <h3 class="text-xl font-semibold text-slate-800 mb-3">Sign Up & Earn Rewards</h3>
                        <p class="text-sm text-slate-500 mb-4">Sign up to save your orders and earn points on every purchase.</p>
                        <button @click="openRewards = true"
                                class="w-full py-3 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-900 transition">
                            Sign Up / Log In
                        </button>
                    </div>
                @endif

            </div>

            <!-- RIGHT / ORDER SUMMARY -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 pt-4 pb-6 px-4 md:p-6 rounded-lg md:rounded-lg shadow overflow-hidden border-t-4 border-[var(--mainColor)] bg-white">

                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--mainColor)]/5 to-transparent rounded-bl-full"></div>

                    <h3 class="text-2xl font-bold text-slate-800 pt-2 pb-4 lg:p-6 border-b border-gray-300 mb-6">Order Summary</h3>

                    <div class="space-y-3 max-h-64 overflow-y-auto custom-scrollbar">
                        @foreach($cartItems as $item)
                            <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition-colors">
                                <div class="w-12 h-12 bg-slate-300 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                    🍸
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-800">{{ $item->product->name }}</p>
                                    <p class="text-sm text-slate-500">Qty: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-amber-600 font-bold">{{ $currency }}{{ number_format($item->subtotal) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="font-semibold text-slate-800">
                                <span>{{ $currency }}{{ number_format($subtotals) }}</span>
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Service Fee</span>
                            <span class="font-semibold text-slate-800">{{ $currency }}{{ number_format($serviceFee) }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Tax Fee</span>
                            <span class="font-semibold text-slate-800">{{ $currency }}{{ number_format($taxFee) }}</span>
                        </div>
                        
                        <!-- Divider -->
                        <div class="border-t border-gray-200 my-4"></div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Bonus Used</span>
                            <span class="font-semibold text-slate-800">{{ $currency }}{{ number_format($bonusUsed) }}</span>
                        </div>
                        <div class="flex justify-between font-bold pt-3">
                            <span>Total</span>
                            <span class="text-slate-800">{{ $currency }}{{ number_format($total) }}</span>
                        </div>
                    </div>

                    @if($orderStatus === 'pending')
                        <!-- <div class="flex items-center justify-between mt-6 border-t border-gray-300 pt-4">
                            <button wire:click="cancelOrder" class="btn-primary">
                                Cancel Order
                            </button>

                            <button wire:click="editOrder"
                                class="btn-secondary">
                                Edit Order
                            </button>
                        </div> -->
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- SIGNUP MODAL -->
    <div x-show="openRewards" x-transition x-cloak class="fixed inset-0 bg-black/50 px-2  flex items-center justify-center z-50">
        <div @click.away="openRewards = false" x-cloak class="w-full max-w-md bg-white rounded-2xl shadow-lg px-4 py-6 md:p-6">
            <h3 class="text-xl font-bold text-slate-800">Join {{ $bar->name }}</h3>
            <p class="text-sm text-slate-500 mt-2">Enter your phone number to start earning rewards and save your orders.</p>

            <div class="mt-4 space-y-5">
                <input type="text" wire:model="name" placeholder="Your Name" class="w-full px-4 py-4 rounded-lg border border-gray-400 focus:ring-2 focus:ring-slate-800 outline-none"/>
                @error('name') 
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p> 
                @enderror

                <input type="tel" wire:model="phone" placeholder="+234 800 000 0000" class="w-full px-4 py-4 rounded-lg border border-gray-400 focus:ring-2 focus:ring-slate-800 outline-none"/>
                @error('phone') 
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p> 
                @enderror

                <label class="flex items-center mt-2">
                    <input type="checkbox" wire:model="sms_opt_in" class="mr-2">
                    Send me promotions and offers
                </label>

                <button wire:click="updateCustomerDetails" wire:loading.attr="disabled" wire:target="updateCustomerDetails" class="w-full mt-4 btn-secondary transition flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                >
                    <span wire:loading.remove wire:target="updateCustomerDetails">
                        Verify & Sign Up
                    </span>

                    <span wire:loading wire:target="updateCustomerDetails" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8v8H4z">
                            </path>
                        </svg>
                        Processing...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
