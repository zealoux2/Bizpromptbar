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
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded-full">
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
                

                <div x-data="storeUI()" x-init="init()">

                    <div class="flex space-x-3 overflow-x-auto py-4">

                        <!-- Popular -->
                        <button 
                            @click="setCategory('Popular Drinks')"
                            :class="buttonClass('Popular Drinks')"
                            class="flex items-center space-x-2 rounded-full px-3 py-2 font-medium border flex-shrink-0 whitespace-nowrap transition">
                            <img src="/images/winesvg.png" class="w-5" alt="">
                            <span>Popular Drinks</span>
                        </button>

                        <!-- Other Categories -->
                        @foreach($categories as $category)
                            <button @click="setCategory('{{ $category }}')" :class="buttonClass('{{ $category }}')"
                                class="flex items-center space-x-2 rounded-full px-3 py-2 border font-medium flex-shrink-0 whitespace-nowrap transition">

                                <!-- ✅ Auto Category Icon -->
                                <img src="/images/winesvg.png" class="w-5" alt="">
                                <span>{{ $category }}</span>
                            </button>
                        @endforeach

                    </div>

                    <!-- ✅ Product Grid -->
                    <div class="grid grid-cols-2 gap-y-7 gap-x-4 mt-4">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <div x-show="true"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 -translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-2" class="rounded-xl bg-white border relative overflow-hidden">

                                <!-- Product Image -->
                                <img :src="'/storage/' + product.image" class="w-full h-40 object-cover rounded-lg" />

                                <div class="p-3 space-y-3">

                                    <h3 class="font-semibold text-sm mt-2 line-clamp-1" x-text="product.name"></h3>
                                    <p class="text-gray-600 text-xs line-clamp-1" x-text="product.description"></p>

                                    <!-- Price + Quantity Controls -->
                                    <div class="md:flex justify-between items-center space-y-3">
                                        <span class="font-bold text-lg" x-text="'₦' + product.price"></span>

                                        <div class="flex items-center space-x-2">
                                            <button @click="decreaseQty(product.id)"
                                                class="bg-gray-200 rounded-full w-6 h-6 flex justify-center items-center text-black">−</button>

                                            <span class="text-sm w-5 text-center font-semibold" x-text="qty[product.id]"></span>

                                            <button @click="increaseQty(product.id)"
                                                class="bg-black rounded-full w-6 h-6 flex justify-center items-center text-white">+</button>
                                        </div>
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <button @click="addToCart(product)"
                                        class="mt-3 w-full bg-black text-white py-3 rounded-xl font-semibold text-sm hover:opacity-80 transition">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- ✅ Cart Sidebar / Drawer -->
                    <div class="fixed top-16 right-0 h-full w-80 bg-white shadow-lg px-4 py-7 overflow-y-auto transform transition-transform duration-300"
                        :class="cartOpen ? 'translate-x-0' : 'translate-x-full'">

                        <h2 class="font-bold text-lg mb-4">Your Cart</h2>

                        <template x-for="item in cart" :key="item.product_id">
                            <div class="flex justify-between items-center mb-3 border-b pb-2">
                                <div>
                                    <p class="font-semibold text-sm" x-text="item.name"></p>
                                    <p class="text-gray-500 text-xs" x-text="'₦' + item.price + ' × ' + item.qty"></p>
                                </div>
                                
                                <p class="font-bold" x-text="'₦' + item.total"></p>
                            </div>
                        </template>

                        <div class="mt-4 font-bold text-lg flex justify-between">
                            <span>Total:</span>
                            <span x-text="'₦' + cartTotal()"></span>
                        </div>

                        <button @click="submitCart()"
                                class="mt-4 w-full bg-black text-white py-2 rounded-lg font-semibold hover:opacity-80 transition">
                            Checkout
                        </button>
                    </div>

                    <!-- Toggle Cart Button -->
                    <button @click="cartOpen = !cartOpen"
                            class="fixed bottom-4 right-4 bg-black text-white p-3 rounded-full shadow-lg z-50">
                        Cart (<span x-text="cart.length"></span>)
                    </button>

                </div>

                <script>
                    function storeUI() {
                        return {
                            activeCategory: 'Popular Drinks',
                            products: @js($products),
                            popularProducts: @js($popularProducts),
                            filteredProducts: [],
                            qty: {},
                            cart: [],
                            cartOpen: false,

                            init() {
                                // Initialize quantity
                                [...this.products].forEach(p => this.qty[p.id] = 1);

                                this.filteredProducts = this.popularProducts.length ? this.popularProducts : [];
                            },

                            setCategory(cat) {
                                this.activeCategory = cat;
                                if (cat === 'Popular Drinks') {
                                    this.filteredProducts = this.popularProducts.length ? this.popularProducts : this.products;
                                } else {
                                    this.filteredProducts = this.products.filter(p => p.category === cat);
                                }
                            },

                            buttonClass(cat) {
                                return this.activeCategory === cat
                                    ? 'text-gray-700 bg-white shadow-md boder-0'
                                    : 'text-gray-800 border-gray-300 hover:border-black';
                            },

                            increaseQty(id) {
                                this.qty[id]++;
                            },

                            decreaseQty(id) {
                                if (this.qty[id] > 1) this.qty[id]--;
                            },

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

                                // Reset quantity to 1
                                this.qty[product.id] = 1;

                                // Open cart automatically on mobile
                                this.cartOpen = false;
                            },

                            cartTotal() {
                                return this.cart.reduce((sum, item) => sum + item.total, 0);
                            },

                            submitCart() {
                                // Here you can call Livewire method later
                                $wire.submitCart(this.cart);
                            }
                        }
                    }
                </script>

            </div>
        </div>
    </main>

</div>