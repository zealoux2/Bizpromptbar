<div class=""  x-data="storeUI($wire)" x-init="init()">

    @if($linkExpired)
        <div class="min-h-screen flex items-center justify-center text-center px-6">
            <div>
                <h1 class="text-2xl font-bold text-red-600 mb-4">
                    This link has expired.
                </h1>
                <p class="text-gray-600">
                    Your access session has expired. Please scan the QR code at your table or provided by staff to view our menu.
                </p>
            </div>
        </div>
    @else
        <!-- Header -->
        @include('livewire.store.header')

        @if($customer)
            <div class="text-green-800 px-4 sm:px-6 lg:px-8 mt-6">
                <strong class="font-bold">Welcome back, {{ $customer->name }}!</strong>
            </div>
        @endif

        <!-- Main Content -->
         <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-10 max-w-7xl mx-auto"  x-cloak>
            <!-- Header -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-2">Drinks Menu</h1>

                    <div class="">
                        @if($staff)
                            <div class="md:bg-gray-50 border border-green-200 md:text-green-800 text-gray-50 md:text-base text-sm px-4 py-2 rounded-full">
                            <strong class="">{{ $staff->name }}</strong>  ({{ $staff->role }})
                            </div>
                        @endif

                        @if($table)
                            <div class="border border-[var(--mainColor)] md:text-base text-sm px-4 md:px-6 py-2 rounded-full">
                            <strong class="">{{ $table->label }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
                <p class="text-gray-600">Discover our selection of refreshing beverages</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <!-- Left: Categories + Products -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Search -->
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm"></div>
                        <input type="text" x-model.debounce.300ms="search" placeholder="Search for drinks..." class="relative w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-[var(--mainColor)] focus:ring-4 focus:ring-[var(--mainColor)]/10 text-base transition-all duration-300 shadow-sm">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    </div>

                    <!-- Categories -->
                    <div class="flex space-x-3 overflow-x-auto py-4 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                        <button @click="setCategory('Popular Drinks')" :class="buttonClass('Popular Drinks')" class="flex items-center space-x-3 rounded-full px-5 py-3 font-medium border-2 transition-all duration-300 flex-shrink-0 whitespace-nowrap hover:shadow-md">
                            <img src="/images/winesvg.png" class="w-5 h-5" alt="">
                            <span>Popular Drinks</span>
                        </button>
                        @foreach($categories as $category)
                            <button 
                                @click="setCategory({ id: {{ $category['id'] }}, name: '{{ $category['name'] }}' })"
                                :class="buttonClass('{{ $category['name'] }}')"
                                class="flex items-center space-x-3 rounded-full px-5 py-3 border-2 font-medium transition-all duration-300 flex-shrink-0 whitespace-nowrap hover:shadow-md">
                                <img src="/images/winesvg.png" class="w-5 h-5" alt="">
                                <span>{{ $category['name'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Product Grid (2 cols on all devices) -->
                    <div class="grid grid-cols-2 gap-6 mt-6">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <div x-show="true"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="product-card bg-white rounded-lg border border-gray-100 overflow-hidden  hover:shadow-sm smooth-transition">

                                <div class="relative overflow-hidden group">
                                    <img :src="'/storage/' + product.image" class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-110" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>

                                <div class="p-4 space-y-3">
                                    <h3 class="font-semibold text-sm mt-2 line-clamp-1" x-text="product.name"></h3>

                                    <template x-if="product.description">
                                        <p class="text-gray-500 text-xs line-clamp-2" x-text="product.description"></p>
                                    </template>

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <span class="font-bold text-lg text-[var(--mainColor)]" x-text="currency + Number(product.price).toLocaleString('en-NG', { maximumFractionDigits: 0 })"></span>

                                        <div class="flex items-center gap-2 bg-gray-100 rounded-full px-1 py-1 w-fit">
                                            <button @click="decreaseQty(product.id)" class="w-8 h-8 rounded-full bg-white shadow-sm hover:bg-gray-50 flex items-center justify-center text-gray-600 transition-all hover:shadow-md"><i class="fas fa-minus text-xs"></i></button>

                                            <span class="text-sm font-semibold w-6 text-center" x-text="qty[product.id]"></span>

                                            <button @click="increaseQty(product.id)" class="w-8 h-8 rounded-full bg-[var(--mainColor)] hover:opacity-80 flex items-center justify-center text-white shadow-sm hover:shadow-md transition-all"><i class="fas fa-plus text-xs"></i></button>
                                        </div>
                                    </div>


                                    <button @click="addToCart(product)" class="mt-5 w-full bg-[var(--mainColor)] text-white py-3 rounded-lg font-semibold text-sm hover:opacity-80 transition flex items-center justify-center gap-2">
                                        <i class="fas fa-shopping-cart"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Right: Cart Sidebar for Desktop -->
                <div class="hidden lg:block relative">
                    <div class="sticky top-6">
                        <div x-show="cartOpenDesktop" x-transition class="bg-white rounded-lg shadow py-6 px-4 max-h-[calc(100vh-3rem)] overflow-y-auto smooth-transition" x-data="{ loading: false }">

                            <div class="flex justify-between items-center mb-6 border-b border-gray-200 pb-4">
                                <h2 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                                    <i class="fas fa-shopping-bag text-[var(--mainColor)]"></i>
                                    Your Cart
                                    <span class="bg-[var(--mainColor)] text-white text-xs font-bold px-2 py-1 rounded-full ml-2" x-text="cart.length"></span>
                                </h2>
                                <button @click="clearCart()" class="text-gray-400 hover:text-red-500"><i class="fas fa-trash-alt"></i></button>
                            </div>

                            <template x-for="item in cart" :key="item.product_id">
                                <div class="cart-item flex justify-between items-start mb-4 border-b border-gray-100 pb-4 last:border-0 hover:bg-gray-50 p-2 rounded-lg transition-all">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800" x-text="item.name"></p>

                                        <p class="text-gray-500 text-sm mb-2" x-text="currency + item.price + ' × ' + item.qty"></p>

                                        <div class="flex items-center gap-3 bg-gray-100 rounded-full inline-flex px-2 py-1">
                                            <button @click="decreaseCartQty(item.product_id)" class="w-6 h-6 rounded-full bg-white shadow-sm hover:bg-gray-100 flex items-center justify-center text-gray-600"><i class="fas fa-minus text-xs"></i></button>
                                            <span class="text-sm font-semibold min-w-[20px] text-center" x-text="item.qty"></span>
                                            <button @click="increaseCartQty(item.product_id)" class="w-6 h-6 rounded-full bg-[var(--mainColor)] hover:bg-amber-600 flex items-center justify-center text-white"><i class="fas fa-plus text-xs"></i></button>
                                        </div>
                                    </div>
                                    <div class="text-right items-center">
                                        <p class="font-bold text-gray-700" x-text="currency + item.total.toLocaleString()"></p>

                                        <button @click="removeFromCart(item.product_id)" class="text-red-500 text-sm hover:text-red-500 transition-colors">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <template x-if="cart.length === 0">
                                <div class="text-center py-12">
                                    <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500">Your cart is empty</p>
                                </div>
                            </template>

                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-bold text-xl text-gray-800" x-text="currency + cartTotal().toLocaleString()"></span>
                                </div>

                                <button @click="goToCheckout()" :disabled="loading" class="w-full mt-8 btn-secondary flex items-center justify-center gap-2">
                                    <span x-show="!loading">Proceed to Checkout</span>
                                    <span x-show="loading" class="flex items-center gap-2">
                                        <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a12 12 0 00-12 12h4z"></path>
                                        </svg>
                                        Processing...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Cart Drawer -->
            <div class="lg:hidden"  x-data="{ loading: false }">
                <button @click="cartOpen = !cartOpen" class="fixed bottom-2 right-4 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] text-white p-4 rounded-full shadow-2xl z-50 flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="bg-white text-[var(--mainColor)] font-bold px-2 py-1 rounded-full text-xs" x-text="cart.length"></span>
                </button>

                <div x-show="cartOpen" class="fixed inset-0 z-50 lg:hidden px-2"
                     x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-y-full"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-400"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-full"
                    x-data="{ loading: false }">

                    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="cartOpen = false"></div>

                    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-lg py-6 px-4 max-h-[85vh] overflow-y-auto">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                                <i class="fas fa-shopping-bag text-[var(--mainColor)]"></i>
                                Your Cart
                            </h2>
                            <button @click="cartOpen = false" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-2xl"></i>
                            </button>
                        </div>
                        <template x-for="item in cart" :key="item.product_id">
                            <div class="flex justify-between items-start mb-4 border-b border-gray-100 pb-4">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800" x-text="item.name"></p>

                                    <p class="text-gray-500 text-sm mb-2" x-text="currency + item.price + ' × ' + item.qty"></p>

                                    <div class="flex items-center gap-2 bg-gray-100 rounded-full px-1 py-1 w-fit">
                                        <button @click="decreaseCartQty(item.product_id)"
                                            class="w-8 h-8 rounded-full bg-white shadow-sm hover:bg-gray-50 flex items-center justify-center text-gray-600 transition-all hover:shadow-md">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>

                                        <span class="text-sm font-semibold w-6 text-center" x-text="item.qty"></span>

                                        <button @click="increaseCartQty(item.product_id)"
                                            class="w-8 h-8 rounded-full bg-[var(--secColor)] hover:bg-[var(--mainColor)] flex items-center justify-center text-white shadow-sm hover:shadow-md transition-all">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-700" x-text="currency + item.total.toLocaleString()"></p>

                                    <button @click="removeFromCart(item.product_id)" class="text-red-400 hover:text-red-500"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                        </template>
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-gray-600">Total:</span>
                                <span class="font-bold text-xl text-gray-800" x-text="currency + cartTotal().toLocaleString()"></span>
                            </div>

                            <div class="flex justify-between items-center gap-6">
                                <button @click="clearCart()" class="w-full bg-gray-200 text-gray-600 py-4 rounded-xl font-semibold flex items-center justify-center gap-2">
                                    <span>Clear Cart</span>
                                </button>

                                <button @click="goToCheckout()" 
                                    :disabled="loading || cart.length === 0" 
                                    class="btn-secondary w-full relative group overflow-hidden rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">
                                
                                    <!-- Button Content -->
                                    <div class="relative flex items-center justify-center gap-3">
                                        <span x-show="!loading">
                                            <i class="fas fa-lock mr-2"></i>
                                            Checkout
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

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    @endif

    
    <script>
        function storeUI($wire) {
            return {
                activeCategory: 'Popular Drinks',
                products: @js($products),
                popularProducts: @js($popularProducts),
                qty: {},
                cart: [],
                cartOpen: false,
                search: '',
                loading: false,
                currency: @js($currency ?? '₦'),

                init() {
                    this.cart = @js($cartItems->map(function($i) {
                        return [
                            'product_id' => $i->product_id,
                            'name' => $i->product->name,
                            'price' => $i->price_snapshot,
                            'qty' => $i->quantity,
                            'total' => $i->quantity * $i->price_snapshot,
                        ];
                    }));

                    [...this.products, ...this.popularProducts].forEach(p => {
                        if (!this.qty[p.id]) this.qty[p.id] = 1;
                    });


                    this.cart.forEach(item => {
                        if (!this.qty[item.product_id]) this.qty[item.product_id] = 1;
                    });
                    
                    this.cartOpenDesktop = this.cart.length > 0;
                },


                get filteredProducts() {
                    if (this.search.trim() !== '') {
                        const term = this.search.toLowerCase();
                        return this.products.filter(p =>
                            p.name.toLowerCase().includes(term) ||
                            (p.description && p.description.toLowerCase().includes(term))
                        );
                    }

                    if (this.activeCategory === 'Popular Drinks') {
                        return this.popularProducts;
                    }

                    return this.products.filter(p => p.category_id === this.activeCategory.id);
                },


                setCategory(cat) {
                    this.activeCategory = cat; // cat is now {id, name} object for normal categories
                },

                buttonClass(catName) {
                    if (this.activeCategory === 'Popular Drinks' && catName === 'Popular Drinks') return 'text-gray-50 bg-[var(--secColor)] shadow-md border-none';
                    if (this.activeCategory.name && this.activeCategory.name === catName) return 'text-gray-50 bg-[var(--secColor)] shadow-md border-none';
                    return 'text-gray-800 border-gray-300 hover:border-black';
                },


                increaseQty(id) { this.qty[id]++; },
                decreaseQty(id) { if (this.qty[id] > 1) this.qty[id]--; },

                addToCart(product) {
                    const existing = this.cart.find(i => i.product_id === product.id);
                    const quantity = this.qty[product.id];
                    const totalPrice = product.price * quantity;

                    if (existing) {
                        existing.qty += quantity;
                        existing.total += totalPrice;
                    } else {
                        this.cart.push({
                            product_id: product.id,
                            name: product.name,
                            price: product.price,
                            qty: quantity,
                            total: totalPrice
                        });
                    }

                    this.qty[product.id] = 1;

                    this.cartOpen = false;
                    this.cartOpenDesktop = this.cart.length > 0;

                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `${quantity} ${product.name} added to cart`,
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        background: '#10B981',
                        color: '#fff'
                    });

                    $wire.call('addToCart', product.id, quantity);
                },

                cartTotal() {
                    return this.cart.reduce((sum, item) => sum + item.total, 0);
                },

                removeFromCart(id) {
                    this.cart = this.cart.filter(item => item.product_id !== id);

                    $wire.removeFromCart(id);
                },

                increaseCartQty(id) {
                    const item = this.cart.find(i => i.product_id === id);
                    if (item) {
                        item.qty++;
                        item.total = item.qty * item.price;
                    }

                    $wire.addToCart(id, 1);
                },

                decreaseCartQty(id) {
                    const item = this.cart.find(i => i.product_id === id);
                    if (item && item.qty > 1) {
                        item.qty--;
                        item.total = item.qty * item.price;
                    }

                    $wire.addToCart(id, -1);
                },

                clearCart() {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, clear cart!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $wire.clearCart().then(() => { this.cart = []; });

                            Swal.fire({
                                title: "Cleared!",
                                text: "Your cart has been cleared.",
                                icon: "success"
                            });
                        }
                    });
                },

                goToCheckout() {
                    if (!this.cart.length) return;
                    $wire.redirectToCheckout();
                }

            }
        }
    </script>
</div>