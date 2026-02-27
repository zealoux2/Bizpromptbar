<div class=""
     x-data="{
        // Minimal Alpine UI state only. Search/from/to are entangled with Livewire.
        openOrder: null,
        openModal: false,
        newSale: { staff_id: '', items: [{ product_id: '', quantity: 1, price: 0 }] },
        
        search: @entangle('search').defer,
        from: @entangle('from').defer,
        to: @entangle('to').defer,

        // --- MODAL STATE ---
        openModal: false,
        newSale: {
            staff_id: '',
            items: [{ product_id: '', quantity: 1, price: 0 }],
        },

        submitSales() {
            $wire.addNewSales({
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
                $wire.$refresh();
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
            <div class="p-3 rounded-lg" style="background-color: var(--mainColor);">
                <i class="fas fa-clipboard-list text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 tracking-tight">All Stock Records</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">View all recorded sales and issued drinks</p>
            </div>
        </div>

        <div class="flex space-x-3">
            <button type="button" 
                    @click="openModal = true"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium border border-gray-300 rounded-md bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fa-solid fa-plus mr-2"></i>
                Add Item
            </button>

            <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors"
                    style="background-color: var(--mainColor);"
                    wire:click="exportRecords">
                <i class="fas fa-download mr-2"></i>
                Export Records
            </button>
        </div>
    </div>

    <!-- All-Time Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <!-- Total Sales -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="md:text-xs text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">All-Time Total Sales</p>
                    <p class="text-xl font-semibold" style="color: var(--mainColor);">
                        ₦{{ number_format($staticSummary['sales'], 2) }}
                    </p>
                </div>
                <div class="p-3 rounded-lg" style="background-color: var(--mainColor); opacity: 0.1;">
                    <i class="fas fa-chart-line text-2xl" style="color: var(--mainColor);"></i>
                </div>
            </div>
        </div>

        <!-- Total Remitted -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="md:text-xs text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">All-Time Total Remitted</p>
                    <p class="text-xl font-semibold text-green-600">
                        ₦{{ number_format($staticSummary['remitted'], 2) }}
                    </p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class="fas fa-wallet text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Balance -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="md:text-xs text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">All-Time Outstanding Balance</p>
                    <p class="text-xl font-semibold text-red-600">
                        ₦{{ number_format($staticSummary['balance'], 2) }}
                    </p>
                </div>
                <div class="p-3 bg-red-50 rounded-lg">
                    <i class="fas fa-coins text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters Order Summary and Tables-->
    <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6 space-y-8">
        
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg" style="background-color: var(--mainColor);">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Searched/Filtered Orders</h2>
                    <p class="text-gray-500 text-sm mt-1">All your searched/filtered orders will appear here</p>
                </div>
            </div>
            <div class="text-sm text-gray-600">
                {{ $orders->total() }} record{{ $orders->total() !== 1 ? 's' : '' }} found
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
            <!-- Searchbar -->
            <div class="relative flex-1 w-full sm:w-auto">
                <input type="text"
                       x-model="search"
                       wire:model.live="search"
                       placeholder="Search staff or order number..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Date Filters (Dropdown) -->
            <div x-data="{ open: false }" class="relative">
                <!-- Toggle Button -->
                <button 
                    @click="open = !open"
                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-md transition-colors"
                    style="background-color: var(--mainColor);">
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
                    class="absolute right-0 mt-2 w-72 bg-white border border-gray-200 rounded-md shadow-lg z-50 p-4 space-y-3"
                >
                    <div class="flex flex-col gap-3">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">From:</label>
                            <input type="date"
                                x-model="from"
                                wire:model.live="from"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">To:</label>
                            <input type="date"
                                x-model="to"
                                wire:model.live="to"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reset -->
            <button @click="search=''; from=''; to=''; $wire.set('search',''); $wire.set('from',''); $wire.set('to','');" 
                    class="w-full sm:w-auto px-4 py-2.5 text-sm text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                <i class="fas fa-rotate-left"></i>
                <span>Reset</span>
            </button>
        </div>
    
        <!-- Summary Cards (filtered summary) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Total Sales -->
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Total Sales</p>
                        <p class="text-lg font-semibold" style="color: var(--mainColor);">
                            ₦{{ number_format($this->filteredSummary['sales'] ?? 0, 2) }}
                        </p>
                    </div>
                    <div class="p-3 rounded-lg" style="background-color: var(--mainColor); opacity: 0.1;">
                        <i class="fas fa-chart-line text-xl" style="color: var(--mainColor);"></i>
                    </div>
                </div>
            </div>

            <!-- Total Remitted -->
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Total Remitted</p>
                        <p class="text-lg font-semibold text-green-600">
                            ₦{{ number_format($this->filteredSummary['remitted'] ?? 0, 2) }}
                        </p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <i class="fas fa-wallet text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Balance -->
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Outstanding Balance</p>
                        <p class="text-lg font-semibold text-red-600">
                            ₦{{ number_format($this->filteredSummary['balance'] ?? 0, 2) }}
                        </p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-lg">
                        <i class="fas fa-coins text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm whitespace-nowrap">
                    <thead class="bg-gray-50">
                        <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-3 text-left">Date</th>
                            <th class="px-4 py-3 text-left">Transaction ID</th>
                            <th class="px-4 py-3 text-left">Staff</th>
                            <th class="px-4 py-3 text-left">Table</th>
                            <th class="px-4 py-3 text-center">Products</th>
                            <th class="px-4 py-3 text-center">Total</th>
                            <th class="px-4 py-3 text-center">Remitted</th>
                            <th class="px-4 py-3 text-center">Balance</th>
                            <th class="px-4 py-3 text-center">Payment</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $order->created_at->toDateString() }}</td>

                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $order->order_number ?? 'N/A' }}</td>

                                <td class="px-4 py-3 text-sm text-gray-700">{{ optional($order->staff)->name ?? 'Unknown Staff' }}</td>

                                <td class="px-4 py-3 text-sm text-gray-700">{{ optional($order->table)->label ?? 'Unknown Table' }}</td>

                                <td class="px-4 py-3 text-center" x-data="{ open: false }">
                                    <button @click="open = !open"
                                            class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                        View Products
                                    </button>

                                    <div x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="absolute z-20 mt-2 bg-white border border-gray-200 rounded-md shadow-lg p-3 w-60 text-left">
                                        @foreach ($order->items as $item)
                                            <div class="flex justify-between text-sm text-gray-700 py-1 border-b border-gray-100 last:border-none">
                                                <span>{{ optional($item->product)->name }}</span>
                                                <span>{{ $item->quantity }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-center font-medium text-gray-900">
                                    ₦{{ number_format($order->total_amount, 2) }}
                                </td>

                                <!-- Remitted -->
                                <td class="px-4 py-3 text-center text-green-600 font-medium">
                                    ₦{{ number_format($order->amount_remitted ?? 0, 2) }}
                                </td>

                                <!-- Balance -->
                                <td class="px-4 py-3 text-center font-medium {{ ($order->total_amount - ($order->amount_remitted ?? 0)) > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    ₦{{ number_format($order->total_amount - ($order->amount_remitted ?? 0), 2) }}
                                </td>

                                <!-- Payment -->
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ in_array(strtolower($order->payment_method ?? ''), ['cash']) ? 'bg-green-100 text-green-800' : 
                                           (in_array(strtolower($order->payment_method ?? ''), ['pos']) ? 'bg-blue-100 text-blue-800' : 
                                           (in_array(strtolower($order->payment_method ?? ''), ['transfer']) ? 'bg-yellow-100 text-yellow-800' : 
                                           'bg-gray-100 text-gray-600')) }}">
                                        {{ $order->payment_method ?? 'N/A' }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $order->status ?? 'Pending' }}
                                    </span>
                                </td>

                                <!-- Action Dropdown -->
                                <td class="px-4 py-3 text-center">
                                    <div x-data="{ openAction: false }" class="relative inline-block text-left">
                                        <button @click="openAction = !openAction" 
                                                class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Action
                                            <svg class="-mr-1 ml-2 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7l3-3 3 3m0 6l-3 3-3-3"/>
                                            </svg>
                                        </button>

                                        <div x-show="openAction" 
                                             x-transition
                                             @click.outside="openAction = false"
                                             class="origin-top-right absolute right-0 mt-2 w-32 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                                            <div class="py-1">
                                                <button class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" wire:click="editOrder({{ $order->id }})">
                                                    ✏️ Edit
                                                </button>
                                                <button onclick="confirmDelete({{ $order->id }})" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                    🗑️ Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->count() === 0)
                <div class="text-center py-12">
                    <div class="flex flex-col items-center justify-center">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                        <p class="text-sm font-medium text-gray-900">No orders found</p>
                        <p class="text-sm text-gray-500 mt-1">Try adjusting your search filters</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Add New Sale Modal -->
    <div x-show="openModal" 
         x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm">
        
        <div @click.away="openModal = false" 
             x-show="openModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">

            <!-- Header -->
            <div class="px-6 py-5 border-b border-gray-200" style="background-color: var(--mainColor);">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-white">Add New Sale</h2>
                        <p class="text-white/80 mt-1 text-sm">Complete the form below to record a new sale</p>
                    </div>
                    <button @click="openModal = false" class="text-white/80 hover:text-white transition-colors">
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
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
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
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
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
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Price + Subtotal + Add Button -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Price</label>
                                <input type="text" :value="price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })" 
                                       readonly class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md bg-gray-50 text-gray-700">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Subtotal</label>
                                <input type="text" readonly
                                    :value="subtotal.toLocaleString(undefined, {minimumFractionDigits: 2})"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md bg-gray-50 text-gray-700 font-medium">
                            </div>

                            <div>
                                <button @click="addItem()" 
                                        class="w-full inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white rounded-md transition-colors"
                                        style="background-color: var(--mainColor);">
                                    <i class="fa-solid fa-plus mr-2"></i>
                                    Add Item
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table Section -->
                    <div class="space-y-4">
                        <div class="border border-gray-200 rounded-lg overflow-hidden whitespace-nowrap">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3 text-left">Product</th>
                                        <th class="px-4 py-3 text-center">Qty</th>
                                        <th class="px-4 py-3 text-center">Unit Price</th>
                                        <th class="px-4 py-3 text-center">Subtotal</th>
                                        <th class="px-4 py-3 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <template x-for="(item, index) in addedItems" :key="item.id">
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 text-sm" x-text="item.name"></td>
                                            <td class="px-4 py-3 text-sm text-center" x-text="item.quantity"></td>
                                            <td class="px-4 py-3 text-sm text-center" x-text="item.price.toLocaleString(undefined, {minimumFractionDigits:2})"></td>
                                            <td class="px-4 py-3 text-sm text-center font-medium text-gray-900"
                                                x-text="item.subtotal.toLocaleString(undefined, {minimumFractionDigits:2})"></td>
                                            <td class="px-4 py-3 text-center">
                                                <button @click="removeItem(index)"
                                                        class="inline-flex items-center px-3 py-1 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 transition-colors">
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="addedItems.length === 0">
                                        <td colspan="5" class="px-4 py-8 text-center">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
                                                <p class="text-sm text-gray-500">No items added yet</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Details Section -->
                    <div class="space-y-6">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2">Payment Details</h3>
                        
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
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>

                            <!-- Total -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                                <div class="px-3 py-2 text-sm font-semibold text-gray-900 bg-blue-50 rounded-md border border-blue-100">
                                    Total: {{ Auth::user()->currency }} <span x-text="total.toLocaleString(undefined, {minimumFractionDigits: 2})">0.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> 
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Staff Member</label> 
                                <select x-model="newSale.staff_id" 
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">     
                                    <option value="">-- Choose Staff --</option> 
                                    @foreach ($staffs as $staff) 
                                        <option value="{{ $staff->id }}">{{ $staff->name }}</option> 
                                    @endforeach 
                                </select> 
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Payment Method</label> 
                                <select x-model="paymentMethod" 
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">     
                                    <option value="">-- Select Payment Method --</option> 
                                    <option value="Cash">Cash</option> 
                                    <option value="Pos">POS</option> 
                                    <option value="Transfer">Transfer</option> 
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Buttons -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex justify-end gap-3">
                            <button @click="openModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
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
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                style="background-color: var(--mainColor);">
                                <template x-if="isLoading">
                                    <svg class="animate-spin h-5 w-5 text-white mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <i x-show="!isLoading" class="fa-solid fa-save mr-2"></i>
                                <span x-text="isLoading ? 'Saving…' : 'Save Sale'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Order Modal -->
    <div 
        x-data="{ open: @entangle('showEditModal') }"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm"
    >
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col" 
             @click.away="open = false">
            
            <!-- Header -->
            <div class="px-6 py-5 border-b border-gray-200" style="background-color: var(--mainColor);">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-white">Edit Order</h2>
                        <p class="text-white/80 mt-1 text-sm">Order #<span x-text="$wire.editingOrder.order_number"></span></p>
                    </div>
                    <button @click="open = false" class="text-white/80 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6 space-y-8">
                    <!-- Order Information -->
                    <div class="space-y-6">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2">Order Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Staff Member</label>
                                <select wire:model="editingOrder.staff_id" 
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Staff</option>
                                    @foreach($staffs as $staff)
                                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                                <select wire:model="editingOrder.payment_method"  
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="pos">POS</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-4">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2">Order Items</h3>
                        
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3 text-left">Product Name</th>
                                        <th class="px-4 py-3 text-center">Quantity</th>
                                        <th class="px-4 py-3 text-center">Unit Price</th>
                                        <th class="px-4 py-3 text-center">Sub Total</th>
                                        <th class="px-4 py-3 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <template x-for="(item, index) in $wire.editingItems" :key="item.id">
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                <input type="text" x-model="item.product_name" 
                                                    class="w-full border-0 bg-transparent focus:ring-0" disabled />
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <button 
                                                        @click="
                                                            if(item.quantity > 1) {
                                                                item.quantity--;
                                                                $wire.updateItemQuantity(index, item.quantity);
                                                            }
                                                        "
                                                        class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                        </svg>
                                                    </button>

                                                    <input 
                                                        type="number"
                                                        x-model.number="item.quantity"
                                                        min="1"
                                                        @change="$wire.updateItemQuantity(index, item.quantity)"
                                                        class="w-14 px-2 py-1 text-sm border border-gray-300 rounded-md text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                    />

                                                    <button 
                                                        @click="
                                                            item.quantity++;
                                                            $wire.updateItemQuantity(index, item.quantity);
                                                        "
                                                        class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                <input type="number" x-model="item.price" 
                                                    @change="$wire.updateItemPrice(index, item.price)"
                                                    class="w-full px-2 py-1 text-sm border border-gray-300 rounded-md text-center focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                                    readonly/>
                                            </td>

                                            <td class="px-4 py-3 text-sm text-center font-medium text-gray-900">
                                                <input type="number" x-model="item.subtotal"
                                                    class="w-full px-2 py-1 text-sm border border-gray-300 rounded-md text-center bg-gray-50"
                                                    readonly />
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                <button 
                                                    @click="Swal.fire({
                                                        title: 'Remove Item?',
                                                        text: 'This will permanently delete it from the order.',
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonText: 'Yes, delete it!',
                                                        cancelButtonText: 'Cancel',
                                                    }).then(result => {
                                                        if (result.isConfirmed) {
                                                            $wire.removeItem(index);
                                                        }
                                                    })"
                                                    class="inline-flex items-center px-3 py-1 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 transition-colors">
                                                        Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                            <input type="number" wire:model="editingOrder.total_amount" 
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" />
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Amount Remitted</label>
                            <input type="number" wire:model="editingOrder.amount_remitted" 
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" />
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">
                    <div class="flex justify-end gap-3">
                        <button @click="open = false"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Cancel
                        </button>
                        <button x-data="{ isLoading: false }" 
                                @click="isLoading = true; $wire.updateOrder().then(() => { isLoading = false })" 
                                :disabled="isLoading"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                style="background-color: var(--mainColor);">
                            <svg x-show="isLoading" class="animate-spin h-5 w-5 text-white mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="isLoading ? 'Saving...' : 'Save Changes'"></span>
                        </button>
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

    <!-- SweetAlert Notifications (unchanged - functional only) -->
    <script>
        window.addEventListener('new_sales', event => {
            Swal.fire({
                title: 'Success!',
                text: event.detail.message,
                icon: 'success',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#10B981',
                backdrop: true
            });
        });
    </script>

    <script>
        window.addEventListener('order-updated', event => {
            Swal.fire({
                title: 'Success!',
                text: event.detail.message,
                icon: 'success',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#10B981',
                backdrop: true
            });
        });
    </script>

    <script>
        function confirmDelete(orderId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the order and its items!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('deleteOrder', { id: orderId });
                }
            });
        }
        
        window.addEventListener('order-deleted', event => {
            Swal.fire({
                icon: event.detail.status,
                title: event.detail.message,
                showConfirmButton: false,
                timer: 2000
            });
        });
    </script>

    <script>
       window.addEventListener('items_error', event => {
            Swal.fire({
                icon: event.detail.status,
                title: event.detail.message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    </script>
</div>