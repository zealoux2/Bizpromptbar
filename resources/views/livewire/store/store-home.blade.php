<div class=""  x-data="storeUI()" x-init="init()" wire:ignore.self>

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
            
            @if($staff)
                <div class="md:bg-gray-50 border border-green-200 md:text-green-800 text-gray-50 md:text-base text-sm px-4 py-2 rounded-full">
                   <strong class="">{{ $staff->name }}</strong>  ({{ $staff->role }})
                </div>
            @endif

            @if($table)
                <div class="md:bg-gray-50 border border-green-200 md:text-green-800 text-gray-50 md:text-base text-sm px-4 md:px-6 py-2 rounded-full">
                   <strong class="">{{ $table->label }}</strong>
                </div>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Product Categories -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex justify-between mb-7">
                    <h2 class="text-2xl pt-2 font-bold text-gray-800">Drinks Menu</h2>
                </div>


                <div>

                    <!-- Searchbar -->
                    <div class="relative flex-1 w-full sm:w-auto">
                        <input type="text"
                            x-model.debounce.300ms="search"
                            placeholder="Search for drinks..."
                            class="w-full pl-10 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm transition-all duration-200">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>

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
                    <div class="fixed top-16 right-0 pb-24 h-full w-80 bg-white shadow-lg px-4 py-7 overflow-y-auto transform transition-transform duration-300" :class="cartOpen ? 'translate-x-0' : 'translate-x-full'">

                        <div class="flex justify-between items-center mb-6">
                            <h2 class="font-bold text-lg">Your Cart</h2>

                            <button @click="clearCart()" class="px-4 bg-red-500 text-white py-2 rounded-lg font-semibold hover:bg-red-600 transition">
                                Clear Cart
                            </button>
                        </div>

                        <template x-for="item in cart" :key="item.product_id">
                            <div class="flex justify-between items-center mb-3 border-b pb-2">

                                <div>
                                    <p class="font-semibold text-sm" x-text="item.name"></p>
                                    <p class="text-gray-500 text-xs" x-text="'₦' + item.price + ' × ' + item.qty"></p>

                                    <!-- INCREASE / DECREASE -->
                                    <div class="flex items-center gap-3 mt-2">
                                        <button @click="decreaseCartQty(item.product_id)"
                                            class="h-6 w-6 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center"><i class="fa-solid fa-minus text-xs"></i></button>

                                        <span x-text="item.qty"></span>

                                        <button @click="increaseCartQty(item.product_id)"
                                            class="h-6 w-6 text-white bg-gray-800 rounded-full hover:bg-gray-600 flex items-center justify-center"><i class="fa-solid fa-plus text-xs"></i></button>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="font-bold" x-text="'₦' + item.total"></p>

                                    <!-- DELETE BUTTON -->
                                    <button @click="removeFromCart(item.product_id)"
                                            class="text-red-500 text-sm hover:underline mt-2">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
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
                            qty: {},
                            cart: [],
                            cartOpen: false,
                            search: '',

                            init() {
                                [...this.products, ...this.popularProducts].forEach(p => {
                                    if (!this.qty[p.id]) this.qty[p.id] = 1;
                                });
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

                                return this.products.filter(p => p.category === this.activeCategory);
                            },


                            setCategory(cat) {
                                this.activeCategory = cat;
                            },

                            buttonClass(cat) {
                                return this.activeCategory === cat
                                    ? 'text-gray-700 bg-white shadow-md border-0'
                                    : 'text-gray-800 border-gray-300 hover:border-black';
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
                            },

                            cartTotal() {
                                return this.cart.reduce((sum, item) => sum + item.total, 0);
                            },

                            removeFromCart(id) {
                                this.cart = this.cart.filter(item => item.product_id !== id);
                            },

                            increaseCartQty(id) {
                                const item = this.cart.find(i => i.product_id === id);
                                if (item) {
                                    item.qty++;
                                    item.total = item.qty * item.price;
                                }
                            },

                            decreaseCartQty(id) {
                                const item = this.cart.find(i => i.product_id === id);
                                if (item && item.qty > 1) {
                                    item.qty--;
                                    item.total = item.qty * item.price;
                                }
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
                                    Swal.fire({
                                    title: "Cleaed!",
                                    text: "Your cart has been cleared.",
                                    icon: "success"
                                    });
                                    this.cart = [];
                                    this.cartOpen = true;
                                }
                                });
                                
                                this.cartOpen = true;
                            },

                            isSubmitting: false,

                            submitCart() {
                                if (this.isSubmitting || this.cart.length === 0) return;

                                this.isSubmitting = true;

                                const payload = this.cart.map(item => ({
                                    product_id: item.product_id,
                                    qty: item.qty
                                }));

                                @this.submitCart(payload);

                                // Listen for server confirmation
                                window.addEventListener('orderPlaced', () => {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        title: 'Order submitted successfully!',
                                        showConfirmButton: false,
                                        timer: 2000,
                                        timerProgressBar: true,
                                        background: '#10B981',
                                        color: '#fff'
                                    });

                                    this.cart = [];
                                    this.cartOpen = false;
                                    this.isSubmitting = false;
                                });
                            }


                        }
                    }
                </script>

            </div>
        </div>
    </main>

</div>