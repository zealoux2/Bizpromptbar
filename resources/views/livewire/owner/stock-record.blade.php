<div class=""
     x-data="{
        search: '',
        from: '',
        to: '',
        openOrder: null,

        // --- PAGINATION STATE ---
        perPage: 10,
        currentPage: 1,

        // --- FILTERED ORDERS ---
        get filteredOrders() {
            let orders = @js($orders->items());

            // Filter by search
            if (this.search) {
                const s = this.search.toLowerCase();
                orders = orders.filter(order => {
                    return (
                        (order.staff?.name?.toLowerCase().includes(s)) ||
                        (order.order_number?.toLowerCase().includes(s))
                    );
                });
            }

            // Filter by date range (fixed timezone issue)
            if (this.from || this.to) {
                const fromDate = this.from ? new Date(this.from + 'T00:00:00') : null;
                const toDate = this.to ? new Date(this.to + 'T23:59:59') : null;

                orders = orders.filter(order => {
                    const orderDate = new Date(order.created_at);
                    const t = orderDate.getTime();

                    if (fromDate && t < fromDate.getTime()) return false;
                    if (toDate && t > toDate.getTime()) return false;
                    return true;
                });
            }

            return orders;
        },

        // --- PAGINATION CALCULATIONS ---
        get totalPages() {
            return Math.ceil(this.filteredOrders.length / this.perPage) || 1;
        },
        get paginatedOrders() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredOrders.slice(start, start + this.perPage);
        },

        // --- SUMMARY CARDS ---
        get totalSummary() {
            let total = 0, remitted = 0;
            this.filteredOrders.forEach(order => {
                total += parseFloat(order.total_amount) || 0;
                remitted += parseFloat(order.amount_remitted) || 0;
            });
            return {
                total: total,
                remitted: remitted,
                balance: total - remitted
            };
        },

        // --- MODAL STATE ---
        openModal: false,
        newSale: {
            staff_id: '',
            items: [{ product_id: '', quantity: 1, price: 0 }],
        },

        submitSales() {
            Livewire.find($el.closest('[wire\\:id]').getAttribute('wire:id'))
                .addNewSales({
                    staff_id: this.newSale.staff_id,
                    items: this.addedItems,
                    amount_remitted: this.amountRemitted || 0,
                    payment_method: this.paymentMethod,
                })
                .then(() => {
                    this.addedItems = [];
                    this.selectedStaff = '';
                    this.amountRemitted = 0;
                    this.paymentMethod = '';
                    this.openModal = false;
                })
                .catch(error => {
                    console.error('Save failed:', error);
                    alert('An error occurred while saving.');
                });
        }

    }">



    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-gradient-to-br from-yellow-600 to-yellow-700 rounded-2xl shadow-md">
                <i class="fas fa-clipboard-list text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">All Stock Records</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">View all recorded sales and issued drinks</p>
            </div>
        </div>

        <div class="flex space-x-5">
            <button 
                @click="openModal = true"
                class="bg-[#126E82] text-white px-5 py-2 rounded-md hover:bg-[#0f5a6b] transition">
                + Add New Sales
            </button>

            <button class="flex items-center gap-2 bg-yellow-600 hover:bg-yellow-700 text-white px-5 py-3 rounded-md transition text-sm">
                <i class="fas fa-download"></i>
                <span>Export Records</span>
            </button>
        </div>
    </div>

    <!-- All-Time Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <!-- Total Sales -->
        <div class="bg-white rounded-xl shadow-soft p-5 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 font-medium mb-1">All-Time Total Sales</p>
            <h2 class="text-lg sm:text-xl font-bold text-yellow-600">
                ₦{{ number_format($staticSummary['sales'], 2) }}
            </h2>
        </div>

        <!-- Total Remitted -->
        <div class="bg-white rounded-xl shadow-soft p-5 border-l-4 border-green-500">
            <p class="text-sm text-gray-500 font-medium mb-1">All-Time Total Remitted</p>
            <h2 class="text-lg sm:text-xl font-bold text-green-600">
                ₦{{ number_format($staticSummary['remitted'], 2) }}
            </h2>
        </div>

        <!-- Profit -->
        <!-- <div class="bg-white rounded-xl shadow-soft p-5 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 font-medium mb-1">All-Time Profit</p>
            <h2 class="text-lg sm:text-2xl font-bold text-blue-600">
                ₦{{ number_format($staticSummary['profit'], 2) }}
            </h2>
        </div> -->

        <!-- Balance -->
        <div class="bg-white rounded-xl shadow-soft p-5 border-l-4 border-red-500">
            <p class="text-xs text-gray-500 font-medium mb-1">All-Time Outstanding Balance</p>
            <h2 class="text-lg sm:text-xl font-bold text-red-600">
                ₦{{ number_format($staticSummary['balance'], 2) }}
            </h2>
        </div>
    </div>


    <!-- Search and Filters Order Summary and Tables-->
    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 mb-6 space-y-8 border">
        
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-green-600 rounded-lg shadow">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Searched/Filtered Orders</h2>
                    <p class="text-gray-500 text-sm mt-1">All your searched/filtered table or summary will appear here</p>
                </div>
            </div>
            <div class="text-sm text-gray-500">
                {{ $orders->total() }} record{{ $orders->total() !== 1 ? 's' : '' }} found
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
            <!-- Searchbar -->
            <div class="relative flex-1 w-full sm:w-auto">
                <input type="text"
                       x-model="search"
                       placeholder="Search staff or order number..."
                       class="w-full pl-10 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm transition-all duration-200">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Date Filters (Dropdown) -->
            <div x-data="{ open: false }" class="relative">
                <!-- Toggle Button -->
                <button 
                    @click="open = !open"
                    class="flex items-center gap-2 bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-4 rounded-md transition text-sm"
                >
                    <i class="fa-regular fa-calendar"></i>
                    <span>Filter by Date</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown Panel -->
                <div
                    x-show="open"
                    x-cloak
                    @click.outside="open = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    class="absolute right-0 mt-2 w-72 bg-white border border-gray-200 rounded-2xl shadow-lg z-50 p-4 space-y-3"
                >
                    <div class="flex flex-col gap-3">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">From:</label>
                            <input type="date"
                                x-model="from"
                                class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">To:</label>
                            <input type="date"
                                x-model="to"
                                class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>

                    </div>
                </div>
            </div>

            <!-- Reset -->
            <button @click="search=''; from=''; to='';" 
                    class="w-full sm:w-auto px-4 py-4 text-sm text-gray-600 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-rotate-left"></i>
                <span>Reset</span>
            </button>
        </div>
    
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <!-- Total Sales -->
            <div class="bg-white rounded-xl shadow-soft p-5 border border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">Total Sales</p>
                        <h2 class="text-xl sm:text-lg font-bold text-yellow-600" 
                            x-text="`₦${totalSummary.total.toLocaleString(undefined, {minimumFractionDigits: 2})}`"></h2>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-xl">
                        <i class="fas fa-chart-line text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Remitted -->
            <div class="bg-white rounded-xl shadow-soft p-5 border border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">Total Remitted</p>
                        <h2 class="text-xl sm:text-lg font-bold text-green-600" 
                            x-text="`₦${totalSummary.remitted.toLocaleString(undefined, {minimumFractionDigits: 2})}`"></h2>
                    </div>
                    <div class="p-3 bg-green-50 rounded-xl">
                        <i class="fas fa-wallet text-green-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Balance -->
            <div class="bg-white rounded-xl shadow-soft p-5 border border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">Outstanding Balance</p>
                        <h2 class="text-xl sm:text-lg font-bold text-red-600" 
                            x-text="`₦${totalSummary.balance.toLocaleString(undefined, {minimumFractionDigits: 2})}`"></h2>
                    </div>
                    <div class="p-3 bg-red-50 rounded-xl">
                        <i class="fas fa-coins text-red-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="bg-gray-50 rounded-md shadow-soft border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700">Date</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700">Transaction ID</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700">Staff</th>
                            <th class="px-4 py-4 text-left font-semibold text-gray-700">Products</th>
                            <th class="px-4 py-4 text-right font-semibold text-gray-700">Total</th>
                            <th class="px-4 py-4 text-right font-semibold text-gray-700">Remitted</th>
                            <th class="px-4 py-4 text-right font-semibold text-gray-700">Balance</th>
                            <th class="px-4 py-4 text-center font-semibold text-gray-700">Payment</th>
                            <th class="px-4 py-4 text-center font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-4 text-center font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <template x-for="order in paginatedOrders" :key="order.id">
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- Date -->
                                <td class="px-4 py-4 text-gray-600" 
                                    x-text="new Date(order.created_at).toLocaleDateString()"></td>

                                <!-- Transaction ID -->
                                <td class="px-4 py-4 font-medium text-gray-800" 
                                    x-text="order.order_number ?? 'N/A'"></td>

                                <!-- Staff -->
                                <td class="px-4 py-4 text-gray-700 font-medium" 
                                    x-text="order.staff?.name ?? 'Unknown Staff'"></td>

                                <!-- Products -->
                                <td class="px-4 py-4 text-center" x-data="{ open: false }">
                                    <button @click="open = !open"
                                            class="text-yellow-600 hover:underline text-sm font-medium">
                                        View Products
                                    </button>

                                    <div x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="absolute z-20 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg p-3 w-60 text-left">
                                        <template x-for="item in order.items" :key="item.id">
                                            <div class="flex justify-between text-sm text-gray-700 py-1 border-b border-gray-100 last:border-none">
                                                <span x-text="item.product?.name"></span>
                                                <span x-text="item.quantity"></span>
                                            </div>
                                        </template>
                                    </div>
                                </td>


                                <!-- Total -->
                                <td class="px-4 py-4 text-right font-semibold text-gray-800" 
                                    x-text="`₦${Number(order.total_amount).toLocaleString(undefined, {minimumFractionDigits: 2})}`"></td>

                                <!-- Remitted -->
                                <td class="px-4 py-4 text-right text-green-600 font-medium"
                                    x-text="order.amount_remitted ? `₦${Number(order.amount_remitted).toLocaleString(undefined, {minimumFractionDigits: 2})}` : '₦0.00'"></td>

                                <!-- Balance -->
                                <td class="px-4 py-4 text-right font-medium"
                                    :class="(Number(order.total_amount) - Number(order.amount_remitted || 0)) > 0 ? 'text-red-600' : 'text-green-600'"
                                    x-text="`₦${(Number(order.total_amount) - Number(order.amount_remitted || 0)).toLocaleString(undefined, {minimumFractionDigits: 2})}`"></td>

                                <!-- Payment -->
                                <td class="px-4 py-4 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                        :class="{
                                            'bg-green-100 text-green-700': order.payment_method === 'Cash' || order.payment_method === 'cash',
                                            'bg-blue-100 text-blue-700': order.payment_method === 'Card' || order.payment_method === 'card',
                                            'bg-yellow-100 text-yellow-700': order.payment_method === 'Transfer' || order.payment_method === 'transfer',
                                            'bg-gray-100 text-gray-600': !order.payment_method
                                        }"
                                        x-text="order.payment_method ?? 'N/A'"></span>
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-4 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                        :class="order.status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'"
                                        x-text="order.status ?? 'Pending'"></span>
                                </td>

                                <!-- Action Dropdown -->
                                <td class="px-4 py-4 text-center" x-data="{ open: false }" class="relative">
                                    <div class="relative inline-block text-left">
                                        <button @click="open = !open" 
                                                @click.outside="open = false"
                                                class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-3 py-1.5 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">
                                            Action
                                            <svg class="-mr-1 ml-2 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7l3-3 3 3m0 6l-3 3-3-3"/>
                                            </svg>
                                        </button>

                                        <!-- Dropdown -->
                                        <div x-show="open" 
                                            x-transition 
                                            class="origin-top-right absolute right-0 mt-2 w-32 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                                            <div class="py-1">
                                                <button class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    ✏️ Edit
                                                </button>
                                                <button class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                                    🗑️ Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <template x-if="filteredOrders.length === 0">
                <div class="text-center py-10 text-gray-500">
                    <i class="fas fa-inbox text-3xl text-gray-300 mb-3"></i>
                    <p>No orders found</p>
                </div>
            </template>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>

    
    <!-- Add New Sale Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-40 flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
        <div @click.away="openModal = false" class="bg-white rounded-lg shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">

            <!-- Header -->
            <div class="bg[----mainColor] p-4 text-white" style="background-color: var(--mainColor);">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold">Add New Sale</h2>
                        <p class="text-blue-100 mt-1 text-sm">Complete the form below to record a new sale</p>
                    </div>
                    <button @click="openModal = false" class="text-white/80 hover:text-white transition-colors p-1 rounded-full hover:bg-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6 space-y-8">
                <!-- Alpine sales form -->
                <div x-data="salesForm(@js($categories))" x-init="init()" class="space-y-8">
                    <!-- Product Selection Section -->
                    <div class="space-y-6">
                    
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Category -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select x-model="selectedCategory" @change="filterProducts()"
                                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">-- Select Category --</option>
                                    <template x-for="cat in categories" :key="cat.name">
                                        <option x-text="cat.name" :value="cat.name"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Product -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Product</label>
                                <select x-model="selectedProduct" @change="updatePrice()"
                                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    <option value="">-- Select Product --</option>
                                    <template x-for="p in filteredProducts" :key="p.id">
                                        <option :value="p.id" x-text="p.name"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Quantity -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" min="1" x-model.number="quantity" @input="calcSubtotal()"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            </div>
                        </div>

                        <!-- Price + Subtotal + Add Button -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Price</label>
                                <input type="text" :value="price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 text-gray-700">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Subtotal</label>
                                <input type="text" readonly
                                    :value="subtotal.toLocaleString(undefined, {minimumFractionDigits: 2})"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 text-gray-700 font-medium">
                            </div>

                            <div>
                                <button @click="addItem()" 
                                        class="w-full btn-primary py-3 rounded-lg cursor-pointer  transition-colors font-semibold flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-plus"></i>
                                    Add Item
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table Section -->
                    <div class="space-y-4">
                        
                        <div class="overflow-x-auto border border-gray-200 rounded-xl shadow-sm">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-medium">Product</th>
                                        <th class="px-4 py-3 text-center font-medium">Qty</th>
                                        <th class="px-4 py-3 text-center font-medium">Unit Price</th>
                                        <th class="px-4 py-3 text-center font-medium">Subtotal</th>
                                        <th class="px-4 py-3 text-center font-medium">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 overflow-scroll">
                                    <template x-for="(item, index) in addedItems" :key="item.id">
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3" x-text="item.name"></td>
                                            <td class="px-4 py-3 text-center" x-text="item.quantity"></td>
                                            <td class="px-4 py-3 text-center" x-text="item.price.toLocaleString(undefined, {minimumFractionDigits:2})"></td>
                                            <td class="px-4 py-3 text-center font-semibold text-gray-700"
                                                x-text="item.subtotal.toLocaleString(undefined, {minimumFractionDigits:2})"></td>
                                            <td class="px-4 py-3 text-center">
                                                <button @click="removeItem(index)"
                                                        class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-xs font-medium">
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="addedItems.length === 0">
                                        <td colspan="5" class="text-center py-8 text-gray-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                            No items added yet
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Details Section -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Payment Details</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Amount Remitted</label>
                                
                                <input 
                                    type="text"
                                    :value="amountRemitted.toLocaleString(undefined, { 
                                        minimumFractionDigits: 2, 
                                        maximumFractionDigits: 2 
                                    })"
                                    @input="amountRemitted = parseFloat($event.target.value.replace(/,/g, '')) || 0"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 transition-colors text-gray-700"
                                >
                            </div>


                            <!-- Total -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                                <div class="text-lg font-semibold text-gray-800 bg-blue-50 px-4 py-3 rounded-lg border border-blue-100">
                                    Total: {{ Auth::user()->currency }} <span x-text="total.toLocaleString(undefined, {minimumFractionDigits: 2})">0.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> 
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Staff Member</label> 
                                <select x-model="newSale.staff_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">     
                                    <option value="">-- Choose Staff --</option> 
                                    @foreach ($staffs as $staff) 
                                        <option value="{{ $staff->id }}">{{ $staff->name }}</option> 
                                    @endforeach 
                                </select> 
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Payment Method</label> 
                                <select x-model="paymentMethod" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">     
                                    <option value="">-- Select Payment Method --</option> 
                                    <option value="Cash">Cash</option> 
                                    <option value="Pos">POS</option> 
                                    <option value="Transfer">Transfer</option> 
                                </select>
                            </div>
                        </div>
                    </div>

                    
                    <!-- Modal Buttons -->
                    <div class="border-t border-gray-200 p-6">
                        <div class="flex justify-end gap-3">
                            <div 
                                x-data="{ message: '', visible: false }"
                                x-on:notify.window="message = $event.detail; visible = true; setTimeout(() => visible = false, 6000)"
                                x-show="visible"
                                x-transition
                                class="z-50 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg"
                            >
                                <span x-text="message"></span>
                            </div>
                            <button @click="openModal = false"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors font-medium">
                                Cancel
                            </button>
                            
                            <button  
                                x-data="{ isLoading: false }"
                                @click="
                                    isLoading = true;
                                    submitSales();
                                    setTimeout(() => isLoading = false, 1500);
                                "
                                :disabled="isLoading"
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold flex items-center gap-2 justify-center disabled:opacity-70"
                            >
                                <template x-if="isLoading">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <i x-show="!isLoading" class="fa-solid fa-save"></i>
                                <span x-text="isLoading ? 'Saving…' : 'Save Sale'"></span>
                            </button>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        function salesForm(categories) {
            return {
                categories,
                filteredProducts: [],
                selectedCategory: '',
                selectedProduct: '',
                price: 0,
                quantity: 1,
                subtotal: 0,
                addedItems: [],
                openModal: false,
                amountRemitted: 0,
                paymentMethod: '',

                get total() {
                    return this.addedItems.reduce((sum, item) => sum + item.subtotal, 0);
                },

                init() {
                    this.filterProducts();
                    this.$watch('total', value => {
                        if (this.amountRemitted === 0 || this.amountRemitted === null || this.amountRemitted === this.lastTotal) {
                            this.amountRemitted = value;
                        }
                        this.lastTotal = value;
                    });
                },

                filterProducts() {
                    const cat = this.categories.find(c => c.name === this.selectedCategory);
                    this.filteredProducts = cat ? cat.products : [];
                    this.selectedProduct = '';
                    this.price = 0;
                    this.subtotal = 0;
                },

                updatePrice() {
                    const product = this.filteredProducts.find(p => p.id == this.selectedProduct);
                    this.price = product ? parseFloat(product.price) : 0;
                    this.calcSubtotal();
                },

                calcSubtotal() {
                    this.subtotal = (parseFloat(this.quantity) || 0) * (this.price || 0);
                },

                addItem() {
                    if (!this.selectedProduct) {
                        window.dispatchEvent(new CustomEvent('notify', { detail: 'Please select a product first.' }));
                        return;
                    }

                    const product = this.filteredProducts.find(p => p.id == this.selectedProduct);
                    if (!product) return;

                    const existing = this.addedItems.find(i => i.id == product.id);

                    if (existing) {
                        existing.quantity += this.quantity;
                        existing.subtotal = existing.quantity * existing.price;
                    } else {
                        this.addedItems.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: this.quantity,
                            subtotal: this.quantity * product.price,
                        });
                    }

                    // reset selection
                    this.selectedProduct = '';
                    this.price = 0;
                    this.quantity = 1;
                    this.subtotal = 0;
                },


                removeItem(index) {
                    this.addedItems.splice(index, 1);
                },
            }
        }
    </script>
</div>
