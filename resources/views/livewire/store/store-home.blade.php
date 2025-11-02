<div class="">

    <!-- Header -->
    <header class="bg-gray-600 text-white shadow sticky top-0 z-10">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                @if($bar->logo)
                    <img src="{{ asset('storage/' . $bar->logo) }}" alt="Bar Logo" class="h-16 w-16 rounded-full object-cover">
                @endif

                @if(!$bar->logo)
                    <i class="fas fa-wine-glass-alt text-2xl"></i>
                @endif
                <h1 class="text-2xl font-bold">{{ $bar->name }}</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <button @click="cartOpen = !cartOpen" class="relative bg-white text-indigo-700 px-4 py-2 rounded-lg font-medium hover:bg-indigo-50 transition-all duration-300 shadow-md">
                    <i class="fas fa-shopping-cart mr-2"></i>Cart
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center"></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Product Categories -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex justify-between mb-7">
                    <h2 class="text-2xl pt-2 font-bold text-gray-800">Drinks Menu</h2>
                    @if($staff)
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded">
                            {{ $staff->role }} Name :  <strong>{{ $staff->name }}</strong>
                        </div>
                    @endif
                </div>

                <!-- Searchbar -->
                <div class="relative flex-1 w-full sm:w-auto">
                    <input type="text"
                        x-model="search"
                        wire:model.live="search"
                        placeholder="Search staff or order number..."
                        class="w-full pl-10 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm transition-all duration-200">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                
                
                <div class="flex space-x-4 overflow-x-auto py-5">
                    <a href="" class="bg-gray-50 rounded-full px-10 py-1.5 font-semibold">
                        <span>Popular Drinks</span>
                    </a>
                    @foreach($categories as $category)
                        <a href="" class="bg-gray-50 rounded-full px-10 py-1.5 font-semibold">
                            <span>{{ $category }}</span>
                        </a>
                    @endforeach
                </div>
                
                <div 
                    x-data="{ 
                        openCategory: null,
                        cart: [],
                        cartOpen: false,

                        addToCart(productId, name, price) {
                            const existing = this.cart.find(item => item.id === productId);
                            if (existing) {
                                existing.quantity++;
                            } else {
                                this.cart.push({ id: productId, name, price, quantity: 1 });
                            }
                        },
                        increaseCartQuantity(item) { item.quantity++ },
                        decreaseCartQuantity(item) { if (item.quantity > 1) item.quantity-- },
                        removeFromCart(item) { this.cart = this.cart.filter(i => i.id !== item.id) },
                        get cartSubtotal() {
                            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                        }
                    }"
                >
                    @foreach ($categories as $category)
                        <div class="bg-white rounded overflow-hidden mb-6 border">
                            <!-- Category Header -->
                            <button 
                                @click="openCategory = openCategory === '{{ $category }}' ? null : '{{ $category }}'"
                                class="w-full px-6 py-4 text-left bg-gray-100 text-gray-500 font-semibold flex justify-between items-center"
                            >
                                <div class="flex items-center">
                                    <i class="fas fa-box mr-3"></i>
                                    <span>{{ $category }}</span>
                                </div>
                                <i x-show="openCategory !== '{{ $category }}'" class="fas fa-chevron-down transition-transform duration-300"></i>
                                <i x-show="openCategory === '{{ $category }}'" class="fas fa-chevron-up transition-transform duration-300"></i>
                            </button>

                            <!-- Category Products (Livewire-rendered) -->
                            <div x-show="openCategory === '{{ $category }}'" x-collapse>
                                <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach ($products->where('category', $category) as $product)
                                        <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                                            <div class="flex space-x-4">
                                                <!-- Product Image -->
                                                <div class="flex-shrink-0">
                                                    <img 
                                                        src="{{ $product->image ? asset('storage/' . $product->image) : '/default-image.jpg' }}" 
                                                        alt="{{ $product->name }}" 
                                                        class="w-20 h-20 object-cover rounded-lg"
                                                    >
                                                </div>

                                                <!-- Product Info -->
                                                <div class="flex-grow">
                                                    <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                                                    <span class="text-lg font-semibold text-indigo-700">₦{{ number_format($product->price, 2) }}</span>

                                                    <div class="flex justify-between items-center mt-3">
                                                        <input 
                                                            type="number" 
                                                            x-model.number="qty_{{ $product->id }}" 
                                                            min="1" 
                                                            placeholder="Qty" 
                                                            class="w-16 text-center border border-gray-300 rounded py-1"
                                                        >
                                                    </div>

                                                    <button 
                                                        @click="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})"
                                                        class="w-full mt-3 bg-gray-400 text-white py-2 rounded-lg font-medium hover:bg-gray-500 transition-all duration-300 shadow-md"
                                                    >
                                                        Add to Cart
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>


            </div>

            <!-- Cart Sidebar -->
            <div x-show="cartOpen" x-transition:enter="slide-enter-active" x-transition:leave="slide-leave-active" class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Your Order</h2>
                        <button @click="cartOpen = false" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Cart Items -->
                    <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                                <div>
                                    <h3 class="font-medium text-gray-800" x-text="item.name"></h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <button @click="decreaseCartQuantity(item)" class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors">
                                            <i class="fas fa-minus text-xs text-gray-700"></i>
                                        </button>
                                        <span x-text="item.quantity" class="text-gray-600"></span>
                                        <button @click="increaseCartQuantity(item)" class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300 transition-colors">
                                            <i class="fas fa-plus text-xs text-gray-700"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium text-gray-800" x-text="'$' + (item.price * item.quantity).toFixed(2)"></p>
                                    <button @click="removeFromCart(item)" class="text-red-500 hover:text-red-700 text-sm mt-1">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </template>
                        <div x-show="cart.length === 0" class="text-center py-8 text-gray-500">
                            <i class="fas fa-shopping-cart text-4xl mb-3"></i>
                            <p>Your cart is empty</p>
                        </div>
                    </div>

                    <!-- Cart Total -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium" x-text="'$' + cartSubtotal.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Tax (10%)</span>
                            <span class="font-medium" x-text="'$' + (cartSubtotal * 0.1).toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Service Fee</span>
                            <span class="font-medium">$2.00</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span x-text="'$' + (cartSubtotal + (cartSubtotal * 0.1) + 2).toFixed(2)"></span>
                        </div>
                    </div>

                    <!-- Order Button -->
                    <button 
                        @click="makeOrder" 
                        :disabled="cart.length === 0"
                        :class="{'bg-gray-400 cursor-not-allowed': cart.length === 0, 'bg-gradient-to-r from-purple-600 to-indigo-700 hover:from-purple-700 hover:to-indigo-800': cart.length > 0}"
                        class="w-full mt-6 text-white py-3 rounded-lg font-bold transition-all duration-300 shadow-md flex items-center justify-center"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>
                        Make Order
                    </button>
                </div>
            </div>
        </div>
    </main>

</div>