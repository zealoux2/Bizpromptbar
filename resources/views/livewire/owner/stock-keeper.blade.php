<div class="min-h-screen bg-gray-50">
    <div  
        x-data="stockKeeper({ 
            staffList: @js($staffList), 
            categories: @js($categories) 
        })" 
        x-init="init()"
        class="space-y-6 py-6"
    >
        <!-- Header -->
        <div class="px-4 lg:px-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="p-3 bg-gradient-to-br from-yellow-600 to-yellow-700 rounded-2xl shadow-md">
                        <i class="fas fa-cash-register text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Daily Stock Record</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            Record drinks issued by each staff member today.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Search -->
        <div class="px-4 lg:px-6">
            <div class="relative max-w-md">
                <input 
                    type="text"
                    placeholder="Search staff..."
                    x-model="searchStaff"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 shadow-sm transition-all duration-200"
                >
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>
        
        <!-- No Staff Found -->
        <template x-if="filteredStaff.length === 0">
            <div class="text-center text-gray-500 py-12 px-4">
                <i class="fas fa-user-slash text-4xl text-gray-300 mb-4"></i>
                <p class="text-sm font-medium text-gray-600">No staff found matching your search.</p>
                <p class="text-xs text-gray-400 mt-1">Try adjusting your search terms</p>
            </div>
        </template>

        <!-- Staff Accordions -->
        <div class="space-y-4 px-4 lg:px-6" x-data="{ openStaff: null }">
            <template x-for="staff in filteredStaff" :key="staff.id">
                <div class="bg-white rounded-xl shadow-soft border border-gray-200 overflow-hidden">
                    <!-- Staff Header (Accordion Trigger) -->
                    <div 
                        @click="openStaff = (openStaff === staff.id ? null : staff.id)"
                        class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 p-4 sm:p-6 cursor-pointer hover:bg-yellow-50 transition-colors duration-200"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-yellow-600"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-bold text-lg text-gray-800 truncate" x-text="staff.name"></h2>
                                <p class="text-sm text-gray-500 truncate">Staff Member</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4 w-full sm:w-auto">
                            <div class="text-right sm:text-left">
                                <p class="text-xs text-gray-500 sm:hidden">Sold Today</p>
                                <p class="text-sm text-gray-600 hidden sm:block">Total Sold Today</p>
                                <p class="text-lg sm:text-xl font-bold text-yellow-600" 
                                    x-text="getTotalQty(staff.id).toLocaleString()"></p>
                            </div>
                            <i class="fa-solid text-gray-400 transition-transform duration-200 flex-shrink-0"
                               :class="openStaff === staff.id ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </div>
                    </div>

                    <!-- Staff Body -->
                    <div x-show="openStaff === staff.id" x-collapse x-cloak class="border-t border-gray-100">
                        <div class="p-4 sm:p-6">
                            {{-- Categories Accordion --}}
                            <div class="space-y-4">
                                <template x-for="category in categories" :key="category.name">
                                    <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden">
                                        {{-- Category Header --}}
                                        <div 
                                            @click="open = !open" 
                                            class="bg-gray-50 hover:bg-gray-100 cursor-pointer p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 transition-colors duration-200"
                                        >
                                            <div class="flex items-center gap-3 min-w-0">
                                                <i class="fas fa-folder text-gray-400 flex-shrink-0"></i>
                                                <div class="min-w-0 flex-1">
                                                    <span class="font-semibold text-gray-700 block truncate" x-text="category.name"></span>
                                                    <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded-full mt-1 inline-block" 
                                                        x-text="`${category.products.length} products`"></span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 w-full sm:w-auto">
                                                <!-- Drink Search -->
                                                <div class="relative flex-1 sm:flex-none sm:w-64">
                                                    <input 
                                                        type="text" 
                                                        placeholder="Search drinks..."
                                                        x-model="category.search"
                                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 pl-9 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 shadow-sm"
                                                    >
                                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                                </div>

                                                <i class="fa-solid text-gray-400 transition-transform duration-200 flex-shrink-0" 
                                                :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                            </div>
                                        </div>

                                        {{-- Products Table --}}
                                        <div x-show="open" x-collapse x-cloak class="bg-white border-t border-gray-100">
                                            <div class="overflow-x-auto">
                                                <table class="w-full text-sm">
                                                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                                        <tr>
                                                            <th class="p-3 text-left font-medium">Product</th>
                                                            <th class="p-3 text-center font-medium">Qty</th>
                                                            <th class="p-3 text-right font-medium">Price</th>
                                                            <th class="p-3 text-right font-medium">Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-100">
                                                        <template x-for="product in filteredProducts(category)" :key="product.id">
                                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                                <td class="p-3 font-medium text-gray-800 min-w-0">
                                                                    <div class="flex items-center gap-3">
                                                                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                            <i class="fas fa-cube text-yellow-600 text-xs"></i>
                                                                        </div>
                                                                        <span class="truncate" x-text="product.name"></span>
                                                                    </div>
                                                                </td>
                                                                <td class="p-3 text-center">
                                                                    <input 
                                                                        type="number" min="0"
                                                                        class="w-16 sm:w-20 border border-gray-300 rounded-lg px-2 py-1 text-center focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all duration-200 text-sm"
                                                                        x-model.number="orderInputs[staff.id][product.id].qty"
                                                                        @input="calcSubtotal(staff.id, product.id)"
                                                                    >
                                                                </td>
                                                                <td class="p-3 text-right text-gray-700 font-medium whitespace-nowrap"
                                                                    x-text="`₦${product.price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`"></td>
                                                                <td class="p-3 text-right text-gray-700 font-medium whitespace-nowrap"
                                                                    x-text="`₦${orderInputs[staff.id][product.id].subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`"></td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Totals and Save --}}
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                                    {{-- Total Quantity --}}
                                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                                        <p class="text-sm text-gray-600 font-medium mb-1">Total Quantity</p>
                                        <p class="text-xl font-bold text-gray-800" 
                                           x-text="getTotalQty(staff.id).toLocaleString()"></p>
                                    </div>

                                    {{-- Total Amount --}}
                                    <div class="bg-yellow-50 rounded-xl p-4 text-center">
                                        <p class="text-sm text-gray-600 font-medium mb-1">Total Amount</p>
                                        <p class="text-xl font-bold text-yellow-600 whitespace-nowrap" 
                                           x-text="`₦${getTotalAmount(staff.id).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`"></p>
                                    </div>

                                    {{-- Amount Remitted --}}
                                    <div class="bg-green-50 rounded-xl p-4 text-center sm:col-span-2 lg:col-span-1">
                                        <p class="text-sm text-gray-600 font-medium mb-2">Amount Remitted</p>
                                        <input 
                                            type="number" min="0"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-center focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 text-sm"
                                            x-model.number="remitted[staff.id]"
                                            placeholder="Enter amount"
                                        >
                                    </div>
                                </div>

                                {{-- Save Button --}}
                                <div class="flex justify-end">
                                    <button wire:loading.attr="disabled"
                                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                        @click="$wire.saveOrder(staff.id, orderInputs[staff.id], remitted[staff.id] || 0)">
                                        <span wire:loading.remove class="flex items-center gap-2">
                                            <i class="fas fa-save"></i>
                                            <span class="hidden sm:inline">Save Order</span>
                                            <span class="sm:hidden">Save</span>
                                        </span>
                                        <span wire:loading class="flex items-center gap-2">
                                            <i class="fas fa-spinner fa-spin"></i>
                                            <span class="hidden sm:inline">Processing...</span>
                                            <span class="sm:hidden">Saving...</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <script>
        function stockKeeper({ staffList, categories }) {
            return {
                staffList,
                categories,
                searchStaff: '',
                orderInputs: {},
                remitted: {},

                init() {
                    this.staffList.forEach(staff => {
                        this.orderInputs[staff.id] = {};
                        this.remitted[staff.id] = 0;
                        this.categories.forEach(cat => {
                            cat.search = '';
                            cat.products.forEach(product => {
                                this.orderInputs[staff.id][product.id] = {
                                    qty: 0,
                                    price: product.price,
                                    subtotal: 0,
                                };
                            });
                        });
                    });
                },

                get filteredStaff() {
                    const query = this.searchStaff.toLowerCase().trim();
                    if (!query) return this.staffList;
                    return this.staffList.filter(s => s.name.toLowerCase().includes(query));
                },

                
                filteredProducts(category) {
                    const query = (category.search || '').toLowerCase().trim();
                    if (!query) return category.products;
                    return category.products.filter(p => p.name.toLowerCase().includes(query));
                },

                calcSubtotal(staffId, productId) {
                    const product = this.orderInputs[staffId][productId];
                    product.subtotal = product.qty * product.price;
                },

                getTotalAmount(staffId) {
                    return Object.values(this.orderInputs[staffId]).reduce((sum, p) => sum + p.subtotal, 0);
                },

                getTotalQty(staffId) {
                    return Object.values(this.orderInputs[staffId]).reduce((sum, p) => sum + p.qty, 0);
                },
            };
        }
    </script>
</div>
